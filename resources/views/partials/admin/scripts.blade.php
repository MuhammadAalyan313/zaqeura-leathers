
   <!-- Required Jqurey -->
   <script src="{{ asset('/plugins/Jquery/dist/jquery.min.js')}}"></script>
   <script src="{{ asset('/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
   <script src="{{ asset('/plugins/tether/dist/js/tether.min.js')}}"></script>

   <!-- Required Fremwork -->
   <script src="{{ asset('/plugins/bootstrap/js/bootstrap.min.js')}}"></script>

   <!-- Scrollbar JS-->
   <script src="{{ asset('/plugins/jquery-slimscroll/jquery.slimscroll.js')}}"></script>
   <script src="{{ asset('/plugins/jquery.nicescroll/jquery.nicescroll.min.js')}}"></script>

   <!--classic JS-->
   <script src="{{ asset('/plugins/classie/classie.js')}}"></script>

   <!-- notification -->
   <script src="{{ asset('/plugins/notification/js/bootstrap-growl.min.js')}}"></script>

   <!-- Sparkline charts -->
   <script src="{{ asset('/plugins/jquery-sparkline/dist/jquery.sparkline.js')}}"></script>

   <!-- Counter js  -->
   <script src="{{ asset('/plugins/waypoints/jquery.waypoints.min.js')}}"></script>
   <script src="{{ asset('/plugins/countdown/js/jquery.counterup.js')}}"></script>

   <!-- Echart js -->
   <script src="{{ asset('/plugins/charts/echarts/js/echarts-all.js')}}"></script>

   <script src="https://code.highcharts.com/highcharts.js"></script>
   <script src="https://code.highcharts.com/modules/exporting.js"></script>
   <script src="https://code.highcharts.com/highcharts-3d.js"></script>

   <!-- custom js -->
   <script type="text/javascript" src="{{ asset('/js/main.min.js')}}"></script>
   <script type="text/javascript" src="{{ asset('/pages/dashboard.js')}}"></script>
   <script type="text/javascript" src="{{ asset('/pages/elements.js')}}"></script>
   <script src="{{ asset('assets/js/menu.min.js')}}"></script>
<script>
var $window = $(window);
var nav = $('.fixed-button');
$window.scroll(function(){
    if ($window.scrollTop() >= 200) {
       nav.addClass('active');
    }
    else {
       nav.removeClass('active');
    }
});
</script>
<script>
let variantIndex = 1;

document.getElementById('add-variant').addEventListener('click', function () {

    let wrapper = document.getElementById('variants-wrapper');

    let html = `
        <div class="variant-item row mb-2">
            <div class="col-md-4">
                <input type="text" name="variants[${variantIndex}][name]" class="form-control" placeholder="Variant Name">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[${variantIndex}][price]" class="form-control" placeholder="Price">
            </div>
            <div class="col-md-3">
                <input type="number" name="variants[${variantIndex}][stock]" class="form-control" placeholder="Stock">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-variant">X</button>
            </div>
        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    variantIndex++;
});

// REMOVE VARIANT
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-variant')) {
        e.target.closest('.variant-item').remove();
    }
});
</script>

</body>

</html>
