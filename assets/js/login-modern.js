// Modern enhancements for login page
$(document).ready(function () {
  // Floating label effect
  $('.form-control').each(function () {
    var $input = $(this);
    $input.on('focus blur input', function (e) {
      if ($input.val() || e.type === 'focus') {
        $input.addClass('has-value');
      } else {
        $input.removeClass('has-value');
      }
    });
  });

  // Show/hide password toggle
  var $pwdInput = $('#exampleInputPassword1');
  $pwdInput.after('<span id="togglePwd" style="position:absolute;right:20px;top:50%;transform:translateY(-50%);cursor:pointer;font-size:1.2em;color:#888;"><i class="fa fa-eye"></i></span>');
  $('#togglePwd').on('click', function () {
    var type = $pwdInput.attr('type') === 'password' ? 'text' : 'password';
    $pwdInput.attr('type', type);
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });
  $('#exampleInputPassword1').parent().css('position', 'relative');

  // Ripple effect on button
  $('.auth-form-btn').on('click', function (e) {
    var $btn = $(this);
    var $ripple = $('<span class="ripple"></span>');
    var offset = $btn.offset();
    var x = e.pageX - offset.left;
    var y = e.pageY - offset.top;
    $ripple.css({
      left: x,
      top: y
    });
    $btn.append($ripple);
    setTimeout(function () {
      $ripple.remove();
    }, 600);
  });

  // Card entrance animation
  $('.auth-form-light').css({opacity:0, transform:'translateY(40px)'}).animate({opacity:1, top:0}, 700);
});

// Ripple effect CSS
var rippleStyle = document.createElement('style');
rippleStyle.innerHTML = `
  .ripple {
    position: absolute;
    border-radius: 50%;
    transform: scale(0);
    animation: ripple 0.6s linear;
    background-color: rgba(33,150,243,0.4);
    width: 100px;
    height: 100px;
    pointer-events: none;
    z-index: 10;
  }
  @keyframes ripple {
    to {
      transform: scale(2.5);
      opacity: 0;
    }
  }
`;
document.head.appendChild(rippleStyle);
