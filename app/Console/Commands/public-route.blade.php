<html>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>

    <style>
        body {

            background-color: #eee;
        }

        table th,
        table td {
            text-align: center;
        }

        table tr:nth-child(even) {
            background-color: #BEF2F5
        }

        .table-xs {
            margin: 0 auto;
        }



        .table-xs>div {
            padding: 20px;
            text-align: center;
            border: 1px solid #fff;
            word-break: break-all;
        }


        .row-header {
            background-color: #000;
            color: #fff;
            overflow: hidden;
            font-weight: 600;

        }

        .table-xs .header {
            background-color: #BEF2F5;
            font-weight: 600;

        }
    </style>
    <script>
        responsiveTable('#table-id');
        balanceSize();	// on load get balance on size if the 
    </script>
</head>

<body>
    <div class="container">
        <div class="row">
            <h1>{{$routeCount}} public routes found!</h1>
            <h3>There is about a 30% error rate.</h3>
        </div>
        <div class="row">

            <div class="container">
                <h2>Routes Table : </h2>

                <!--Important don't remove hidden-sm and xs -->
                <table class="table table-striped table-class hidden-sm hidden-xs" id="table-id">
                    <tr>
                        <th>#</th>
                        <th>url</th>
                        <th>response type</th>
                        <th>code</th>
                        <th>error</th>
                    </tr>
                    @foreach( $routes as $k=>$route)
                    <tr>
                        <td>{{$k}}</td>
                        <td>{{$route['url']}}</td>
                        <td>{{$route['response_type']}}</td>
                        <td>{{$route['code']}}</td>
                        <td>{{$route['error']}}</td>
                    </tr>
                    @endforeach
                </table>

                <!--Important don't remove visible-sm-block visible-xs-block -->
                <div class="row visible-sm-block visible-xs-block table-xs" style="width: 100% ;">

                </div>
                <p> Dadkhah! </a></p>
            </div> <!-- 		End of Container -->


            <!-- 		Developed By Yasser Mas -->
        </div>
    </div>
</body>

</html>