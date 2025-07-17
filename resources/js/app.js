import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

toastr.options = {
  closeButton: true,
  progressBar: true,
  positionClass: 'toast-top-right',
  preventDuplicates: true,
  showDuration: 300,
  hideDuration: 1000,
  timeOut: 5000,
  extendedTimeOut: 1000,
  showEasing: 'swing',
  hideEasing: 'linear',
  showMethod: 'fadeIn',
  hideMethod: 'fadeOut'
};


window.toastr = toastr;
// Listen for toastr events
document.addEventListener('DOMContentLoaded', function () {
  window.addEventListener('toastr:success', event => {
    toastr.success(event.detail.message);
  });

  window.addEventListener('toastr:error', event => {
    toastr.error(event.detail.message);
  });
});

// Hot module replacement support for Vite (if using)
if (import.meta.hot) {
  import.meta.hot.accept();
}
