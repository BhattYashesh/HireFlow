document.addEventListener('DOMContentLoaded', () => {
  const searchOpen = document.getElementById('searchOpen');
  const searchPanel = document.getElementById('globalSearch');
  const searchClose = document.getElementById('searchClose');
  if (searchOpen && searchPanel) {
    searchOpen.addEventListener('click', () => { searchPanel.classList.toggle('open'); if(searchPanel.classList.contains('open')) searchPanel.querySelector('input')?.focus(); });
    searchClose?.addEventListener('click', () => searchPanel.classList.remove('open'));
  }

  // Employee card swipe: buttons and mouse/touch drag share the same server-backed action.
  const cards = [...document.querySelectorAll('.employee-card')];
  let current = 0, dragging = false, startX = 0, deltaX = 0, activeCard = null;
  const showCard = () => {
    cards.forEach((card, i) => { card.style.display = i === current ? '' : 'none'; card.classList.toggle('current-card', i === current); });
    // if (cards.length && current >= cards.length) {
    //   const wrap = document.getElementById('cardWrap');
    //   if (wrap) const isEmployee = window.location.pathname.includes('/employee/');
    //   wrap.innerHTML = isEmployee ? '<div class="empty-state"><div class="empty-illustration">✓</div><h3>You’re all caught up!</h3><p>You’ve reviewed every available company.</p><a class="btn primary" href="jobs.php">Find jobs</a></div>' : '<div class="empty-state"><div class="empty-illustration">✓</div><h3>You’re all caught up!</h3><p>You’ve reviewed every available profile. Search all talent to explore candidates again.</p><a class="btn primary" href="search.php">Search candidates</a></div>';
    // }
    if (cards.length && current >= cards.length) {
    const wrap = document.getElementById('cardWrap');

    if (wrap) {
        const isEmployee = window.location.pathname.includes('/employee/');

        wrap.innerHTML = isEmployee
            ? '<div class="empty-state"><div class="empty-illustration">✓</div><h3>You’re all caught up!</h3><p>You’ve reviewed every available company.</p><a class="btn primary" href="jobs.php">Find jobs</a></div>'
            : '<div class="empty-state"><div class="empty-illustration">✓</div><h3>You’re all caught up!</h3><p>You’ve reviewed every available profile. Search all talent to explore candidates again.</p><a class="btn primary" href="search.php">Search candidates</a></div>';
    }
}
  };
  async function decide(card, direction) {
    if (!card || card.dataset.busy === '1') return;
    card.dataset.busy = '1';
    try {
      const data = new FormData(); data.append('action','decision'); data.append('employee_id',card.dataset.id); data.append('company_id',card.dataset.id); data.append('decision',direction);
      const res = await fetch('index.php', {method:'POST',body:data,headers:{'X-Requested-With':'XMLHttpRequest'}});
      const result = await res.json();
      if (!result.ok) throw new Error('Could not save selection');
      card.classList.add(direction === 'right' ? 'fly-right' : 'fly-left');
      window.setTimeout(() => { current++; showCard(); }, 320);
    } catch (err) {
      card.dataset.busy = '0';
      alert('Could not save your selection. Check your database connection and try again.');
    }
  }
  cards.forEach(card => {
    card.addEventListener('pointerdown', e => {
      if (e.target.closest('button')) return;
      dragging = true; activeCard = card; startX = e.clientX; deltaX = 0;
      card.setPointerCapture?.(e.pointerId); card.classList.add('dragging');
    });
    card.addEventListener('pointermove', e => {
      if (!dragging || card !== activeCard) return;
      deltaX = e.clientX - startX;
      card.style.transform = `translateX(${deltaX}px) rotate(${deltaX / 18}deg)`;
      card.style.opacity = String(Math.max(.65, 1 - Math.abs(deltaX) / 700));
    });
    const endDrag = () => {
      if (!dragging || card !== activeCard) return;
      dragging = false; card.classList.remove('dragging'); card.style.opacity = '';
      if (Math.abs(deltaX) > 100) decide(card, deltaX > 0 ? 'right' : 'left');
      else card.style.transform = '';
      activeCard = null; deltaX = 0;
    };
    card.addEventListener('pointerup', endDrag); card.addEventListener('pointercancel', endDrag);
  });
  document.querySelectorAll('.swipe-btn').forEach(btn => btn.addEventListener('click', () => decide(btn.closest('.employee-card'), btn.dataset.decision)));
  document.querySelectorAll('[data-profile],[data-open-employee]').forEach(btn => btn.addEventListener('click', () => {
    const id = btn.dataset.profile || btn.dataset.openEmployee;
    const modal = document.getElementById('employeeModal');
    const body = document.getElementById('employeeModalBody');
    if (!modal || !body) { window.location.href = 'search.php'; return; }
    body.innerHTML = '<p class="muted">Loading profile…</p>'; modal.hidden = false;
    fetch(`employee-detail.php?id=${encodeURIComponent(id)}`).then(r => r.json()).then(p => {
      if (p.error) throw new Error(p.error);
      const safe = v => String(v ?? 'Not specified').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
      body.innerHTML = `<div class="detail-head"><img src="${safe(p.image || 'assets/avatar-placeholder.svg')}" alt=""><div><div class="eyebrow">CANDIDATE PROFILE</div><h2>${safe(p.name)}</h2><p class="muted">${safe(p.title)}</p></div></div><div class="detail-grid"><div><small>INDUSTRY</small><b>${safe(p.industry)}</b></div><div><small>EXPERIENCE</small><b>${safe(p.experience)} years</b></div><div><small>EXPECTED SALARY</small><b>${p.salary ? '₹'+safe(p.salary)+' LPA':'Not specified'}</b></div><div><small>LOCATION</small><b>${safe(p.location)}</b></div><div><small>EMAIL</small><b>${safe(p.email)}</b></div><div><small>PHONE</small><b>${safe(p.phone)}</b></div></div><h3 class="detail-subtitle">Skills</h3><p>${safe(p.skills)}</p><h3 class="detail-subtitle">About</h3><p>${safe(p.bio)}</p>`;
    }).catch(() => body.innerHTML = '<p class="alert error">Could not load this profile.</p>');
  }));
  document.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', () => { const modal = btn.closest('.modal-backdrop'); if(modal) modal.hidden = true; }));
  document.querySelectorAll('.modal-backdrop').forEach(modal => modal.addEventListener('click', e => { if(e.target === modal) modal.hidden = true; }));
  document.querySelectorAll('.copy-meeting').forEach(btn => btn.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(btn.dataset.copy); btn.textContent='Copied!'; setTimeout(()=>btn.textContent='Copy meeting ID',1300); }
    catch { prompt('Copy meeting ID:',btn.dataset.copy); }
  }));

  // Camera capture: put captured image into a File input so the existing PHP upload handler saves it.
  const cameraModal = document.getElementById('cameraModal');
  const video = document.getElementById('cameraVideo');
  let cameraStream = null;
  const stopCamera = () => { cameraStream?.getTracks().forEach(t=>t.stop()); cameraStream=null; if(video) video.srcObject=null; if(cameraModal) cameraModal.hidden=true; };
  document.getElementById('openCamera')?.addEventListener('click', async () => {
    if(!cameraModal) return;
    cameraModal.hidden=false;
    try { cameraStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'},audio:false}); video.srcObject=cameraStream; }
    catch { alert('Camera could not be opened. Allow camera permission and use localhost or HTTPS.'); stopCamera(); }
  });
  document.querySelectorAll('[data-close-camera]').forEach(b=>b.addEventListener('click',stopCamera));
  document.getElementById('capturePhoto')?.addEventListener('click', () => {
    if(!video || !video.videoWidth) return;
    const canvas=document.getElementById('cameraCanvas'); canvas.width=video.videoWidth; canvas.height=video.videoHeight;
    canvas.getContext('2d').drawImage(video,0,0);
    canvas.toBlob(blob => {
      if(!blob) return;
      const file=new File([blob],'camera-profile.jpg',{type:'image/jpeg'});
      const transfer=new DataTransfer(); transfer.items.add(file);
      const input=document.getElementById('profileImage'); input.files=transfer.files;
      document.getElementById('profilePreview').src=URL.createObjectURL(file);
      stopCamera();
    },'image/jpeg',.9);
  });
  document.getElementById('profileImage')?.addEventListener('change', e => {
    const file=e.target.files?.[0]; if(file) document.getElementById('profilePreview').src=URL.createObjectURL(file);
  });

  // Google Maps optional integration: use a real API key in post-job.php for interactive map.
  const map = document.getElementById('jobMap'), locationInput = document.getElementById('jobLocation');
  const mapSearch = document.getElementById('mapSearch');
  window.initJobMap = function() {
    if (!map || !window.google?.maps) return;
    map.innerHTML='';
    const gmap=new google.maps.Map(map,{center:{lat:22.3039,lng:70.8022},zoom:11,mapTypeControl:false,streetViewControl:false});
    let marker=null;
    const choose=(place,lat,lng)=>{
      locationInput.value=place; document.getElementById('latitude').value=lat; document.getElementById('longitude').value=lng;
      if(marker) marker.setMap(null);
      marker=new google.maps.Marker({position:{lat,lng},map:gmap});
    };
    gmap.addListener('click', async e=>{
      const lat=e.latLng.lat(),lng=e.latLng.lng();
      const geocoder=new google.maps.Geocoder();
      geocoder.geocode({location:{lat,lng}},(results,status)=>choose(status==='OK'&&results[0]?results[0].formatted_address:`${lat.toFixed(5)}, ${lng.toFixed(5)}`,lat,lng));
    });
    const search=()=>{
      const geocoder=new google.maps.Geocoder(); const q=mapSearch.value.trim(); if(!q)return;
      geocoder.geocode({address:q},(results,status)=>{
        if(status==='OK'&&results[0]){const p=results[0].geometry.location;gmap.setCenter(p);gmap.setZoom(14);choose(results[0].formatted_address,p.lat(),p.lng());}
        else alert('Location not found. Try a more specific address.');
      });
    };
    document.getElementById('mapSearchBtn')?.addEventListener('click',search);
    mapSearch?.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();search();}});
  };
  document.getElementById('mapSearchBtn')?.addEventListener('click', () => {
    if (!window.google?.maps) {
      const q=mapSearch?.value.trim(); if(q && locationInput) locationInput.value=q;
      if(q) alert('Location text filled. Add a Google Maps JavaScript API key to enable clickable map coordinates.');
    }
  });
  showCard();
});
