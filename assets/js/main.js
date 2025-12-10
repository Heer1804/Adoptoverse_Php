$(document).ready(function () {

  // aside menus expand/collapse (with arrows)
  $('.nav-link').on('click', function () {
    $('.nav-link .a').removeClass('ri-arrow-down-s-line').addClass('ri-arrow-right-s-line');
    $(this).next('.menu_dropdown').toggle(300);
    $('.menu_dropdown').not($(this).next('.menu_dropdown')).slideUp(300);
    $(this).children('.a').removeClass('ri-arrow-right-s-line').addClass('ri-arrow-down-s-line');
  });

  // datepicker
  jQuery('#datepicker').datepicker({
    format: 'dd-mm-yyyy',
    startDate: '+1d'
  });

  // full screen toggle
  $('#full').on('click', function () {
    $('.ri-fullscreen-fill').toggleClass('ri-fullscreen-exit-fill');
  });

  // dropdown toggles
  $('.founder').on('click', function () {
    $('.dropdown').toggle();
  });

  $('.b_title').on('click', function () {
    $('.b_drop').toggle();
  });

  $('.so_btn').on('click', function () {
    $('.s_drop').toggle();
  });

  $('.lang').on('click', function () {
    $('.us_drop').toggle();
  });

  $('.app').on('click', function () {
    $('.bar_dropdown').toggle();
  });

  // dark mode toggle
  $('#moon').on('click', function () {
    $('body').toggleClass('moon');
    $('.ri-moon-line').toggleClass('ri-sun-line');
    $('aside').toggleClass('dark');

    if ($('body').hasClass('moon')) {
      $('.top').css('background-color', '#292e32');
      $('.main').css('background-color', '#000');
      $('.gm').css('color', '#fff');
      $('.input').css('background-color', '#000');
      $('.earning,.orders,.customers,.balance,.date,.revenue,.founder,.m_head,.best,.r_head,.source,.recent,.foot,.company')
        .css('background-color', '#ced4d4');
    } else {
      $('.top').css('background-color', '#fff');
      $('.main').css('background-color', '#f3f3f9');
      $('.gm').css('color', '#495057');
      $('.input').css('background-color', '#f3f3f9');
      $('.earning,.orders,.customers,.balance,.date,.revenue,.founder,.m_head,.best,.r_head,.source,.recent,.foot,.company')
        .css('background-color', '#fff');
    }
  });

  // sidebar toggle (collapse = icons only, expand = icons + labels)
  $('.ri-bar-chart-horizontal-line').on('click', function () {
    $('aside').toggleClass('collapsed');
    $('.main').toggleClass('ml-70');
    $('.top').toggleClass('ml-70');
    $('.foot').toggleClass('l-72');

    // toggle logo
    var img_1 = $("img#home-btn");
    var img1_src = "assets/images/logo_white.png";
    var img2_src = "assets/images/logo-sm.png";

    img_1.attr("src", img_1.attr("src") === img1_src ? img2_src : img1_src);
  });
  

});
