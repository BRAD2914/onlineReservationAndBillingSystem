/* book-room.js — availability flow (room-type based booking) */
var S={ci:null,co:null,type:'',room:null,isFH:false,nights:0,services:[],amenities:[]};

function fmt(d){if(!d)return'';var x=new Date(d+'T00:00:00');return x.toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'});}
function nts(a,b){return Math.round((new Date(b)-new Date(a))/86400000);}
function php(n){return'\u20B1'+Number(n).toLocaleString('en-PH',{minimumFractionDigits:2});}
function ucw(s){return(s||'').replace(/_/g,' ').replace(/\b\w/g,function(c){return c.toUpperCase();});}
function tCls(t){t=(t||'').toLowerCase();if(t.includes('deluxe'))return'at-dlx';if(t.includes('suite'))return'at-ste';if(t.includes('function hall'))return'at-fh';if(t.includes('twin'))return'at-twn';if(t.includes('standard'))return'at-std';return'at-def';}
function tEmoji(t){t=(t||'').toLowerCase();if(t.includes('function hall'))return'\uD83C\uDF89';if(t.includes('suite'))return'\u2B50';if(t.includes('deluxe'))return'\uD83C\uDF1F';return'\uD83C\uDFE8';}

function goStep(n){
  [1,2,3].forEach(function(i){
    document.getElementById('step'+i).classList.toggle('active',i===n);
    var num=document.getElementById('snum'+i),lbl=document.getElementById('slbl'+i);
    if(i<n){num.className='step-num done';lbl.className='step-label done';num.innerHTML='<i class="fas fa-check" style="font-size:10px;"></i>';}
    else if(i===n){num.className='step-num active';lbl.className='step-label active';num.textContent=i;}
    else{num.className='step-num pending';lbl.className='step-label pending';num.textContent=i;}
    if(i<3)document.getElementById('sline'+i).className='step-line'+(i<n?' done':'');
  });
  document.getElementById('booking-widget').scrollIntoView({behavior:'smooth',block:'start'});
}

document.addEventListener('DOMContentLoaded',function(){
  flatpickr('#s1_ci',{dateFormat:'Y-m-d',altInput:true,altFormat:'M j, Y',minDate:'today',onChange:function(_,d){
    S.ci=d;
    var isFH=document.getElementById('s1_type').value.toLowerCase().includes('function hall');
    if(isFH){S.co=d;coP.setDate(d);}
    else{var m=new Date(d);m.setDate(m.getDate()+1);coP.set('minDate',m);if(S.co&&new Date(S.co)<=new Date(d)){S.co=null;coP.clear();}}
    upBtn();
  }});
  var coP=flatpickr('#s1_co',{dateFormat:'Y-m-d',altInput:true,altFormat:'M j, Y',minDate:new Date().fp_incr(1),onChange:function(_,d){S.co=d;upBtn();}});
  window._coP=coP;
  function upBtn(){var isFH=document.getElementById('s1_type').value.toLowerCase().includes('function hall');document.getElementById('btnCheck').disabled=!(S.ci&&(isFH||S.co));}
  window._upBtn=upBtn;

  document.getElementById('bookingForm').addEventListener('submit',function(){
    if(S.isFH)document.getElementById('f_co').value=document.getElementById('f_ci').value;
    document.getElementById('submitBtn').classList.add('loading');
  });
});

function onTypeChange(){
  var isFH=document.getElementById('s1_type').value.toLowerCase().includes('function hall');
  document.getElementById('coGroup').style.display=isFH?'none':'flex';
  document.getElementById('ciLabel').textContent=isFH?'Event Date':'Check-in Date';
  if(isFH&&S.ci&&window._coP){S.co=S.ci;window._coP.setDate(S.ci);}
  if(window._upBtn)window._upBtn();
}

function doCheck(){
  var isFH=document.getElementById('s1_type').value.toLowerCase().includes('function hall');
  if(isFH)S.co=S.ci;
  S.type=document.getElementById('s1_type').value;
  S.isFH=isFH;
  S.nights=isFH?1:nts(S.ci,S.co);
  goStep(2);
  document.getElementById('availTitle').textContent='Available Room Types';
  document.getElementById('availSub').innerHTML='<i class="fas fa-calendar-alt"></i> '+fmt(S.ci)+(isFH?' (Event Day)':' &rarr; '+fmt(S.co));
  document.getElementById('nightsBar').innerHTML='<i class="fas fa-moon"></i> '+(isFH?'Event booking &mdash; single day':S.nights+' night'+(S.nights!==1?'s':'')+' &nbsp;&middot;&nbsp; Check-in 2:00 PM &nbsp;&middot;&nbsp; Check-out 12:00 PM');
  document.getElementById('availResults').innerHTML='<div class="loading-rooms"><div class="spinner"></div><p style="color:#888;font-size:13px;">Checking availability...</p></div>';
  var csrf=document.querySelector('meta[name="csrf-token"]').content;
  var url=document.getElementById('booking-widget').dataset.availUrl;
  var p=new URLSearchParams({check_in:S.ci,check_out:S.co||S.ci,room_type:S.type,_token:csrf});
  fetch(url,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-TOKEN':csrf},body:p.toString()})
    .then(function(r){return r.json();}).then(renderRoomTypes)
    .catch(function(){document.getElementById('availResults').innerHTML='<div class="no-rooms"><i class="fas fa-exclamation-triangle"></i><p>Something went wrong.</p><small>Please try again.</small></div>';});
}

// Group individual rooms by type — guest picks a type, not a specific room
function renderRoomTypes(data){
  var rooms=data.available,el=document.getElementById('availResults');
  if(!rooms||!rooms.length){
    el.innerHTML='<div class="no-rooms"><i class="fas fa-bed"></i><p>No rooms available for the selected dates.</p><small>Try different dates or remove the room type filter.</small></div>';
    return;
  }
  // Aggregate by room_type
  var types={};
  rooms.forEach(function(r){
    var t=r.room_type;
    if(!types[t]){types[t]={room_type:t,rate:r.rate,capacity:r.capacity,image:r.image,amenities:r.amenities||[],count:0};}
    types[t].count++;
    if(r.rate<types[t].rate)types[t].rate=r.rate; // show lowest rate
  });
  var html='<div class="avail-grid">';
  Object.values(types).forEach(function(rt){
    var total=rt.rate*S.nights;
    var safeType=rt.room_type.replace(/[^a-zA-Z0-9]/g,'_');
    var rtj=JSON.stringify(rt).replace(/"/g,'&quot;');
    html+='<div class="avail-card" id="card_type_'+safeType+'" onclick="selRoomType('+rtj+')">'
      +'<div class="avail-thumb '+tCls(rt.room_type)+'" style="'+(rt.image?'background-image:url(\''+rt.image+'\');background-size:cover;background-position:center;':'')+'">'
      +'<span class="avail-badge">'+ucw(rt.room_type)+'</span>'
      +'<span class="sel-badge"><i class="fas fa-check"></i> Selected</span>'
      +(rt.image?'':tEmoji(rt.room_type))+'</div>'
      +'<div class="avail-body"><h4>'+ucw(rt.room_type)+'</h4>'
      +'<div class="avail-tags">'
      +(rt.capacity?'<span><i class="fas fa-user-friends"></i> Up to '+rt.capacity+' guests</span>':'')
      +'<span><i class="fas fa-door-open"></i> '+rt.count+' room'+(rt.count!==1?'s':'')+' available</span>'
      +'</div>'
      +(rt.amenities&&rt.amenities.length?'<div class="avail-amenities">'+rt.amenities.slice(0,6).map(function(a){return'<span class="avail-amenity-pill"><i class="fas '+(a.icon||'fa-check')+'" style="font-size:9px;"></i> '+a.name+'</span>';}).join('')+'</div>':'')
      +'<div class="avail-footer"><div class="avail-price"><strong>'+php(rt.rate)+'</strong><small>/night</small>'
      +(S.nights>1?'<div class="tot">Total: '+php(total)+'</div>':'')+'</div>'
      +'<button class="btn-sel">Select</button></div></div></div>';
  });
  el.innerHTML=html+'</div>';
}

function renderCostBox(){
  var room=S.room;
  if(!room)return;
  var roomTotal=room.rate*S.nights;
  var svcTotal=S.services.reduce(function(sum,s){return sum+s.price*s.qty;},0);
  var amTotal=S.amenities.reduce(function(sum,a){return sum+a.price*a.qty;},0);
  var grandTotal=roomTotal+svcTotal+amTotal;
  var vatIncluded=Math.round(roomTotal*(12/112)*100)/100;

  document.getElementById('srDates').textContent=fmt(S.ci)+(S.isFH?' (Event Day)':' \u2192 '+fmt(S.co));
  document.getElementById('srTotal').textContent=php(grandTotal);
  document.getElementById('srNights').textContent=S.isFH?'per event':S.nights+' night'+(S.nights!==1?'s':'');
  document.getElementById('f_co').value=S.co||S.ci;

  var html=
    '<div class="cost-row"><span>'+ucw(room.room_type)+'</span><span>'+php(room.rate)+' &times; '+S.nights+' '+(S.isFH?'day':'night'+(S.nights!==1?'s':''))+'</span></div>'
    +'<div class="cost-row" style="color:#bbb;font-size:11px;font-style:italic;"><span>VAT 12% (included)</span><span>'+php(vatIncluded)+'</span></div>';

  S.services.forEach(function(svc,i){
    html+='<div class="cost-row cost-row-svc">'
      +'<span style="display:flex;align-items:center;gap:6px;">'
      +'<button type="button" onclick="changeServiceQty('+i+',-1)" class="svc-qty-btn">\u2212</button>'
      +'<span class="svc-qty-num">'+svc.qty+'</span>'
      +'<button type="button" onclick="changeServiceQty('+i+',1)" class="svc-qty-btn svc-qty-btn-plus">+</button>'
      +' '+svc.name+'</span>'
      +'<span>'+php(svc.price*svc.qty)+'</span>'
      +'</div>';
  });

  S.amenities.forEach(function(am,i){
    html+='<div class="cost-row cost-row-svc">'
      +'<span style="display:flex;align-items:center;gap:6px;">'
      +'<button type="button" onclick="changeAmenityQty('+i+',-1)" class="svc-qty-btn">\u2212</button>'
      +'<span class="svc-qty-num">'+am.qty+'</span>'
      +'<button type="button" onclick="changeAmenityQty('+i+',1)" class="svc-qty-btn svc-qty-btn-plus">+</button>'
      +' '+am.name+'</span>'
      +'<span>'+php(am.price*am.qty)+'</span>'
      +'</div>';
  });

  html+='<div class="cost-row total"><span>Total</span><span>'+php(grandTotal)+'</span></div>'
    +(S.isFH?'':'<div class="cost-nights-ctrl"><button type="button" class="nights-btn" onclick="changeNights(-1)" aria-label="Remove a night">\u2212</button><span class="nights-label">'+S.nights+' night'+(S.nights!==1?'s':'')+'</span><button type="button" class="nights-btn nights-btn-plus" onclick="changeNights(1)" aria-label="Add a night">+</button></div>')
    +'<div style="font-size:10px;color:#bbb;margin-top:5px;"><i class="fas fa-info-circle"></i> A specific room will be assigned by our front desk after payment is confirmed.</div>';

  document.getElementById('costBox').innerHTML=html;

  var wrap=document.getElementById('f_services_wrap');
  if(wrap){
    wrap.innerHTML='';
    S.services.forEach(function(svc,i){
      wrap.innerHTML+='<input type="hidden" name="services['+i+'][id]" value="'+svc.id+'">'
        +'<input type="hidden" name="services['+i+'][qty]" value="'+svc.qty+'">';
    });
  }
  var awrap=document.getElementById('f_amenities_wrap');
  if(awrap){
    awrap.innerHTML='';
    S.amenities.forEach(function(am,i){
      awrap.innerHTML+='<input type="hidden" name="amenities['+i+'][id]" value="'+am.id+'">'
        +'<input type="hidden" name="amenities['+i+'][qty]" value="'+am.qty+'">';
    });
  }
}

function selRoomType(roomType){
  S.room=roomType;
  S.services=[];
  S.amenities=[];
  document.querySelectorAll('.svc-chip-active').forEach(function(c){
    c.classList.remove('svc-chip-active');
    c.querySelector('.svc-chip-icon').className='fas fa-plus svc-chip-icon';
  });
  document.querySelectorAll('.avail-card').forEach(function(c){c.classList.remove('selected');});
  var safeType=roomType.room_type.replace(/[^a-zA-Z0-9]/g,'_');
  var card=document.getElementById('card_type_'+safeType);
  if(card)card.classList.add('selected');
  var ftEl=document.getElementById('f_room_type');
  if(ftEl)ftEl.value=roomType.room_type;
  document.getElementById('f_ci').value=S.ci;
  document.getElementById('f_co').value=S.co||S.ci;
  document.getElementById('srName').textContent=ucw(roomType.room_type);
  renderCostBox();
  goStep(3);
}

function toggleService(btn){
  var id=btn.dataset.id,name=btn.dataset.name,price=parseFloat(btn.dataset.price),unit=btn.dataset.unit;
  var idx=S.services.findIndex(function(s){return s.id===id;});
  if(idx>=0){
    S.services.splice(idx,1);
    btn.classList.remove('svc-chip-active');
    btn.querySelector('.svc-chip-icon').className='fas fa-plus svc-chip-icon';
  } else {
    S.services.push({id:id,name:name,price:price,unit:unit,qty:1});
    btn.classList.add('svc-chip-active');
    btn.querySelector('.svc-chip-icon').className='fas fa-check svc-chip-icon';
  }
  if(S.room)renderCostBox();
}

function changeServiceQty(i,delta){
  if(!S.services[i])return;
  var newQty=S.services[i].qty+delta;
  if(newQty<1){
    var chip=document.querySelector('.svc-chip[data-id="'+S.services[i].id+'"]');
    if(chip){chip.classList.remove('svc-chip-active');chip.querySelector('.svc-chip-icon').className='fas fa-plus svc-chip-icon';}
    S.services.splice(i,1);
  } else {
    S.services[i].qty=newQty;
  }
  renderCostBox();
}

function changeAmenityQty(i,delta){
  if(!S.amenities[i])return;
  var newQty=S.amenities[i].qty+delta;
  if(newQty<1){
    var chip=document.querySelector('.svc-chip[data-type="amenity"][data-id="'+S.amenities[i].id+'"]');
    if(chip){chip.classList.remove('svc-chip-active');chip.querySelector('.svc-chip-icon').className='fas fa-plus svc-chip-icon';}
    S.amenities.splice(i,1);
  } else {
    S.amenities[i].qty=newQty;
  }
  renderCostBox();
}

function changeNights(delta){
  var newNights=S.nights+delta;
  if(newNights<1)return;
  S.nights=newNights;
  var co=new Date(S.ci+'T00:00:00');
  co.setDate(co.getDate()+S.nights);
  S.co=co.toISOString().split('T')[0];
  renderCostBox();
}

function toggleMenu(){document.getElementById('mobileNav').classList.toggle('open');}

function switchWidgetTab(btn,tab){
  document.querySelectorAll('.widget-tab').forEach(function(t){t.classList.remove('active');});
  btn.classList.add('active');
  document.getElementById('tabRoom').style.display   = tab==='room'  ? '' : 'none';
  document.getElementById('tabEvent').style.display  = tab==='event' ? '' : 'none';
}

// Called by the "Book Event" button on the Function Hall room card
function switchToEventTab(){
  var tabs = document.querySelectorAll('.widget-tab');
  tabs.forEach(function(t){ t.classList.remove('active'); });
  // Find the event tab button and activate it
  tabs.forEach(function(t){
    if(t.getAttribute('onclick') && t.getAttribute('onclick').indexOf('event') !== -1){
      t.classList.add('active');
    }
  });
  document.getElementById('tabRoom').style.display  = 'none';
  document.getElementById('tabEvent').style.display = '';
  // Scroll to the widget
  var widget = document.getElementById('booking-widget');
  if(widget){
    setTimeout(function(){
      window.scrollTo({ top: widget.getBoundingClientRect().top + window.scrollY - 64, behavior: 'smooth' });
    }, 50);
  }
}

window.addEventListener('scroll',function(){
  var sections=['home','rooms','dine','location','contact'],current='home';
  sections.forEach(function(id){var el=document.getElementById(id);if(el&&window.scrollY>=el.offsetTop-80)current=id;});
  document.querySelectorAll('.nav-tab').forEach(function(a){a.classList.toggle('active',(a.getAttribute('href')||'').replace('#','')===current);});
},{passive:true});

document.querySelectorAll('a[href^="#"]').forEach(function(a){
  a.addEventListener('click',function(e){
    var target=document.querySelector(this.getAttribute('href'));
    if(target){e.preventDefault();window.scrollTo({top:target.getBoundingClientRect().top+window.scrollY-64,behavior:'smooth'});document.getElementById('mobileNav').classList.remove('open');}
  });
});

function toggleAddon(btn){
  var id=btn.dataset.id,name=btn.dataset.name,price=parseFloat(btn.dataset.price),unit=btn.dataset.unit,type=btn.dataset.type||'service';
  var list=type==='amenity'?S.amenities:S.services;
  var idx=list.findIndex(function(s){return s.id===id;});
  if(idx>=0){
    list.splice(idx,1);
    btn.classList.remove('svc-chip-active');
    btn.querySelector('.svc-chip-icon').className='fas fa-plus svc-chip-icon';
  } else {
    list.push({id:id,name:name,price:price,unit:unit,qty:1});
    btn.classList.add('svc-chip-active');
    btn.querySelector('.svc-chip-icon').className='fas fa-check svc-chip-icon';
  }
  if(S.room)renderCostBox();
}
