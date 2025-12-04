// main.js - handles AJAX signup & signin

$(function(){
  $('#signupForm').submit(function(e){
    e.preventDefault();
    var $btn = $('#signupBtn');
    $btn.prop('disabled', true).text('Registering...');
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json'
    }).done(function(resp){
      if (resp.status == 1) {
        $('#signupResult').html('<div class=\"alert alert-success\">'+resp.message+'</div>');
        $('#signupForm')[0].reset();
      } else {
        $('#signupResult').html('<div class=\"alert alert-danger\">'+resp.errors+'</div>');
      }
    }).fail(function(){
      $('#signupResult').html('<div class=\"alert alert-danger\">Something went wrong.</div>');
    }).always(function(){ $btn.prop('disabled', false).text('Register'); });
  });

  $('#signinForm').submit(function(e){
    e.preventDefault();
    var $btn = $('#signinBtn');
    $btn.prop('disabled', true).text('Signing in...');
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json'
    }).done(function(resp){
      if (resp.status == 1) {
        $('#signinResult').html('<div class=\"alert alert-success\">'+resp.message+'</div>');
        // redirect to dashboard
        window.location = '<?= site_url('dashboard') ?>';
      } else {
        $('#signinResult').html('<div class=\"alert alert-danger\">'+resp.errors+'</div>');
      }
    }).fail(function(){
      $('#signinResult').html('<div class=\"alert alert-danger\">Something went wrong.</div>');
    }).always(function(){ $btn.prop('disabled', false).text('Sign In'); });
  });
});
