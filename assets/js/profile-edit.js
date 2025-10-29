// Handles AJAX submission of the profile edit form and broadcasts changes so other pages can update live
(function(){
  if (!('fetch' in window)) return; // conservative

  document.addEventListener('DOMContentLoaded', function(){
    var form = document.querySelector('form[action="userProfile.php"]');
    if (!form) return;

    form.addEventListener('submit', function(ev){
      ev.preventDefault();
      var btn = form.querySelector('button[type=submit]');
      if (btn) btn.disabled = true;

      var data = new FormData(form);
      // Keep the 'profile' field (submit name) so server knows
      if (!data.has('profile')) data.append('profile', '1');

      fetch(form.action, {
        method: form.method || 'POST',
        body: data,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      }).then(function(resp){
        return resp.json().catch(function(){ return { success: false, error: 'Invalid JSON response' }; });
      }).then(function(json){
        if (btn) btn.disabled = false;
        if (json && json.success) {
          // Broadcast the new profile using localStorage (cross-tab) and custom event
          try { localStorage.setItem('workitout.profile.updated', JSON.stringify(json.profile)); } catch(e){}
          window.dispatchEvent(new CustomEvent('workitout:profile:updated', { detail: json.profile }));
          // Friendly inline message
          var msg = document.createElement('div');
          msg.textContent = 'Profile saved.';
          msg.style.marginTop = '10px';
          msg.style.color = '#064e3b';
          form.appendChild(msg);
          setTimeout(function(){ if (msg.parentNode) msg.parentNode.removeChild(msg); }, 2500);
        } else {
          var error = (json && json.error) ? json.error : 'Failed to save profile.';
          var msg = document.createElement('div');
          msg.textContent = error;
          msg.style.marginTop = '10px';
          msg.style.color = '#7f1d1d';
          form.appendChild(msg);
          setTimeout(function(){ if (msg.parentNode) msg.parentNode.removeChild(msg); }, 4000);
        }
      }).catch(function(err){
        if (btn) btn.disabled = false;
        var msg = document.createElement('div');
        msg.textContent = 'Network error while saving profile.';
        msg.style.marginTop = '10px';
        msg.style.color = '#7f1d1d';
        form.appendChild(msg);
        setTimeout(function(){ if (msg.parentNode) msg.parentNode.removeChild(msg); }, 4000);
      });
    });

    // If other tabs/windows update the profile via localStorage, update the form fields
    window.addEventListener('storage', function(e){
      if (e.key === 'workitout.profile.updated' && e.newValue) {
        try {
          var p = JSON.parse(e.newValue);
          for (var k in p) {
            var el = form.querySelector('[name="'+k+'"]');
            if (el) el.value = p[k];
          }
        } catch(e){}
      }
    });
  });
})();
