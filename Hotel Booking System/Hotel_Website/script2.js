$(document).ready(function() {

  // Search toggle
  $("#search-btn").click(function(){
    $("#search-btn").toggleClass('fa-times');
    $(".search-box").toggleClass('active');
  });

  // Login open
  $("#login-btn").click(function(){
    $(".login-form-container").addClass('active');
  });

  // Login close
  $("#form-close").click(function(){
    $(".login-form-container").removeClass('active');
  });

  // Navbar toggle
  $("#menu-bar").click(function(){
    $(".navbar").toggleClass("active");
  });

  // Package form open
  $("#pac-btn").click(function(){
    $(".pac-form-container").addClass('active');
  });

  // Package form close
  $("#form-close").click(function(){
    $(".pac-form-container").removeClass('active');
  });

  // Register form open
  $("#register-btn").click(function(){
    $(".register-form-container").addClass("active");
  });

  // Register form close
  $("#register-close").click(function(){
    $(".register-form-container").removeClass("active");
  });

  // Scroll resets all
  $(document).scroll(function(){
    $("#search-btn").removeClass('fa-times');
    $(".search-box").removeClass('active');
    $("#login-btn").removeClass('fa-times');
    $(".login-form-container").removeClass('active');
    $("#menu-bar").removeClass('fa-times');
    $(".navbar").removeClass('active');
    $(".register-form-container").removeClass("active");
  });

   // Switch from login to register
$("#switch-to-register").click(function (e) {
  e.preventDefault(); // Prevent default link behavior
  $(".login-form-container").removeClass("active");
  $(".register-form-container").addClass("active");
});


     // Switch from register to login
    $("#switch-to-login").click(function (e) {
  e.preventDefault(); // Prevent page reload
  $(".register-form-container").removeClass("active");
  $(".login-form-container").addClass("active");
});


});
