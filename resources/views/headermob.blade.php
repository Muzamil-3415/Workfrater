<html>

<head>

    <!-- links and scripts -->
    <title>Workfrater</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
</head>

<body>


    <nav class="navbar navbar-inverse">

        <div class="container-fluid">




            <div class="navbar-header">

                <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>


                <div class="navbar-header">
                    <!--<a class="navbar-brand" style="color: white;margin-left:4px;" href="#">Workfrater</a>-->

                    <img src="logos//logo4.png" alt="" width="70" height="70">

                </div>


            </div>



            <div class="collapse navbar-collapse" id="myNavbar">
                <form class="navbar-form navbar-left">
                    <!--<div class="form-group">-->
                    <!--<input type="text" id="search_data" placeholder="Enter Student name..." autocomplete="off" class="form-control input-lg" />-->
                    <!--</div>-->

                </form>
                <ul class="nav navbar-nav">



                    <li><a href="#">Find a Person</a></li>
                    <li><a href="#">Job Offers</a></li>
                    <li><a href="#">Find an Organisation</a></li>
                    <li><a href="#">Hire</a></li>

                </ul>

                <ul class="nav navbar-nav navbar-right">
                    <li><a href="{{route('signup')}}" style="color:#f0ad4e"><span
                                class="glyphicon glyphicon-user"></span> Sign Up</a></li>
                    <li><a href="{{route('index')}}" style="color:#f0ad4e"><span
                                class="glyphicon glyphicon-log-in"></span> Login</a></li>
                </ul>
            </div>

        </div>
    </nav>

</body>

</html>
<script>
$(document).ready(function() {

    $('#search_data').autocomplete({
        source: "/fetchMain",
        minLength: 1,
        select: function(event, ui) {
            $('#search_data').val(ui.item.value);
        }
    }).data('ui-autocomplete')._renderItem = function(ul, item) {
        return $("<li class='ui-autocomplete-row'></li>")
            .data("item.autocomplete", item)
            .append(item.label)
            .appendTo(ul);
    };

});
</script>