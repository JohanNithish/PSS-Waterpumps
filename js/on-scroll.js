for (let i=0; i<250; i++){
  $('#contain').append;
}

document.addEventListener('scroll', function(){
  console.log($(window).scrollTop());
  if ($(window).scrollTop() < 150){
    $('.active').removeClass('active');
    $('#1').addClass('active');
  }
  if ($(window).scrollTop() >= 150 && $(window).scrollTop() < 300){
    $('.active').removeClass('active');
    $('#2').addClass('active');
  }
  if ($(window).scrollTop() >= 300 && $(window).scrollTop() < 450){
    $('.active').removeClass('active');
    $('#3').addClass('active');
  }
  if ($(window).scrollTop() >= 450 && $(window).scrollTop() < 600){
    $('.active').removeClass('active');
    $('#4').addClass('active');
  }
  if ($(window).scrollTop() >= 600 && $(window).scrollTop() < 750){
    $('.active').removeClass('active');
    $('#5').addClass('active');
  }
  if ($(window).scrollTop() >= 750 && $(window).scrollTop() < 900){
    $('.active').removeClass('active');
    $('#6').addClass('active');
  }
  if ($(window).scrollTop() >= 900){
    $('.active').removeClass('active');
    $('#1').addClass('active');
  }
});
