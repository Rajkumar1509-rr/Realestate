   <script src="vendor/global/global.min.js"></script>
    <script src="js/custom.min.js"></script>
	<script src="js/deznav-init.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="vendor/chart.js/Chart.bundle.min.js"></script>
<script src="vendor/owl-carousel/owl.carousel.js"></script>

<!-- Vectormap -->
<script src="vendor/jqvmap/js/jquery.vmap.min.js"></script>
<script src="vendor/jqvmap/js/jquery.vmap.world.js"></script>

<!-- Chart piety plugin files -->
<script src="vendor/peity/jquery.peity.min.js"></script>

<!-- Apex Chart -->
<script src="vendor/apexchart/apexchart.js"></script>

<!-- Dashboard 1 -->
<script src="js/dashboard/dashboard-1.js"></script>
<script src="vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="js/plugins-init/datatables.init.js"></script>

    <!-- Daterangepicker -->
    <!-- momment js is must -->
    <script src="vendor/moment/moment.min.js"></script>
    <script src="vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- clockpicker -->
    <script src="vendor/clockpicker/js/bootstrap-clockpicker.min.js"></script>
    <!-- asColorPicker -->
    <script src="vendor/jquery-asColor/jquery-asColor.min.js"></script>
    <script src="vendor/jquery-asGradient/jquery-asGradient.min.js"></script>
    <script src="vendor/jquery-asColorPicker/js/jquery-asColorPicker.min.js"></script>
    <!-- Material color picker -->
    <script src="vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- pickdate -->
    <script src="vendor/pickadate/picker.js"></script>
    <script src="vendor/pickadate/picker.time.js"></script>
    <script src="vendor/pickadate/picker.date.js"></script>
 <!-- Daterangepicker -->
    <script src="js/plugins-init/bs-daterange-picker-init.js"></script>
    <!-- Clockpicker init -->
    <script src="js/plugins-init/clock-picker-init.js"></script>
    <!-- asColorPicker init -->
    <script src="js/plugins-init/jquery-asColorPicker.init.js"></script>
    <!-- Material color picker init -->
    <script src="js/plugins-init/material-date-picker-init.js"></script>
    <!-- Pickdate -->
    <script src="js/plugins-init/pickadate-init.js"></script>
        <script src="vendor/sweetalert2/dist/sweetalert2.min.js"></script>
    <script src="js/plugins-init/sweetalert.init.js"></script>
        <script src="vendor/select2/js/select2.full.min.js"></script>
    <script src="js/plugins-init/select2-init.js"></script>
<script src="vendor/dropzone/dist/dropzone.js"></script>
       <script type = "text/javascript" src = "vendor/jQuery.filer/js/jquery.filer.min.js"></script>
         <script src="vendor/fileinput/fileinput.min.js"></script>
<script>
function carouselReview(){
/*  testimonial one function by = owl.carousel.js */
jQuery('.testimonial-one').owlCarousel({
loop:true,
autoplay:true,
margin:0,
nav:true,
dots: false,
navText: ['<i class="las la-long-arrow-alt-left"></i>', '<i class="las la-long-arrow-alt-right"></i>'],
responsive:{
0:{
items:1
},

480:{
items:1
},

767:{
items:1
},
1000:{
items:1
}
}
})
/*Custom Navigation work*/
jQuery('#next-slide').on('click', function(){
$('.testimonial-one').trigger('next.owl.carousel');
});

jQuery('#prev-slide').on('click', function(){
$('.testimonial-one').trigger('prev.owl.carousel');
});
/*Custom Navigation work*/
}

jQuery(window).on('load',function(){
setTimeout(function(){
carouselReview();
}, 1000);
});
</script>
