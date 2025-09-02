<?php include("utility/header.php"); ?>
    


<div class="wrapper">
    <div class="container">

        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="btn-group pull-right m-t-15">
                    <button type="button" class="btn btn-custom dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Settings <span class="m-l-5"><i class="fa fa-cog"></i></span></button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="#">Action</a></li>
                        <li><a href="#">Another action</a></li>
                        <li><a href="#">Something else here</a></li>
                        <li class="divider"></li>
                        <li><a href="#">Separated link</a></li>
                    </ul>
                </div>
                <h4 class="page-title">Flot Charts</h4>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle card-drop" data-toggle="dropdown" aria-expanded="false">
                            <i class="zmdi zmdi-more-vert"></i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Action</a></li>
                            <li><a href="#">Another action</a></li>
                            <li><a href="#">Something else here</a></li>
                            <li class="divider"></li>
                            <li><a href="#">Separated link</a></li>
                        </ul>
                    </div>

                    <h4 class="header-title m-t-0 m-b-30">Multiple Statistics</h4>

                    <div id="website-stats" style="height: 320px;" class="flot-chart"></div>

                </div>
            </div><!-- end col-->

            <div class="col-lg-6">
                <div class="card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle card-drop" data-toggle="dropdown" aria-expanded="false">
                            <i class="zmdi zmdi-more-vert"></i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Action</a></li>
                            <li><a href="#">Another action</a></li>
                            <li><a href="#">Something else here</a></li>
                            <li class="divider"></li>
                            <li><a href="#">Separated link</a></li>
                        </ul>
                    </div>

                    <h4 class="header-title m-t-0 m-b-30">Realtime Statistics</h4>

                    <div id="flotRealTime" style="height: 320px;" class="flot-chart"></div>

                </div>
            </div><!-- end col-->
        </div>
        <!-- end row -->

        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle card-drop" data-toggle="dropdown"
                           aria-expanded="false">
                            <i class="zmdi zmdi-more-vert"></i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Action</a></li>
                            <li><a href="#">Another action</a></li>
                            <li><a href="#">Something else here</a></li>
                            <li class="divider"></li>
                            <li><a href="#">Separated link</a></li>
                        </ul>
                    </div>

                    <h4 class="header-title m-t-0 m-b-30">Donut Pie</h4>

                    <div id="donut-chart">
                        <div id="donut-chart-container" class="flot-chart" style="height: 260px;">
                        </div>
                    </div>
                </div>
            </div><!-- end col-->

            <div class="col-lg-6">
                <div class="card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle card-drop" data-toggle="dropdown"
                           aria-expanded="false">
                            <i class="zmdi zmdi-more-vert"></i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Action</a></li>
                            <li><a href="#">Another action</a></li>
                            <li><a href="#">Something else here</a></li>
                            <li class="divider"></li>
                            <li><a href="#">Separated link</a></li>
                        </ul>
                    </div>

                    <h4 class="header-title m-t-0 m-b-30">Pie Chart</h4>

                    <div id="pie-chart">
                        <div id="pie-chart-container" class="flot-chart" style="height: 260px;">
                        </div>
                    </div>

                </div>
            </div><!-- end col-->
        </div>
        <!-- end row -->



        <div class="row">
            <div class="col-lg-12">
                <div class="card-box">
                    <div class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle card-drop" data-toggle="dropdown"
                           aria-expanded="false">
                            <i class="zmdi zmdi-more-vert"></i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Action</a></li>
                            <li><a href="#">Another action</a></li>
                            <li><a href="#">Something else here</a></li>
                            <li class="divider"></li>
                            <li><a href="#">Separated link</a></li>
                        </ul>
                    </div>

                    <h4 class="header-title m-t-0 m-b-30">Combine Statistics</h4>

                    <div id="combine-chart">
                        <div id="combine-chart-container" class="flot-chart" style="height: 320px;">
                        </div>
                    </div>

                </div>
            </div><!-- end col-->

        </div>
        <!-- end row -->








<!-- jQuery  -->
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.min.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/bootstrap.min.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/detect.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/fastclick.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.slimscroll.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.blockUI.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/waves.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/wow.min.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.nicescroll.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.scrollTo.min.js"></script>

<!-- Flot chart js -->
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.time.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.tooltip.min.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.resize.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.pie.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.selection.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.stack.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/plugins/flot-chart/jquery.flot.crosshair.js"></script>

<!-- flot init -->
<script src="assets/adminto-14/Admin/Horizontal/assets/pages/jquery.flot.init.js"></script>

<!-- App js -->
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.core.js"></script>
<script src="assets/adminto-14/Admin/Horizontal/assets/js/jquery.app.js"></script>

<?php include("utility/footer.php"); ?>