<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <title>{{title}}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link href="{{url_base}}/core/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{url_base}}/core/bootstrap/css/style.css" type="text/css" />
        <link href="{{url_base}}/core/bootstrap/css/bootstrap-responsive.css" type="text/css" rel="stylesheet" />

        <script type="text/javascript" src="{{url_base}}/core/jquery.min.js"></script>
        <script type="text/javascript" src="{{url_base}}/core/bootstrap/js/bootstrap.js"></script>
        <script type="text/javascript" src="{{url_base}}/core/bootstrap/js/sortable.js"></script>
        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
    </head>
    <body class="ap {{body_class}}">  

        <div class="navbar navbar-fixed-top">
            <div class="navbar-inner">
                <div class="container">
                    <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>
                    <a class="brand" href="{{url_base}}">{{campus_name}}</a>
                    <div class="nav-collapse collapse">

                        <ul class="nav pull-right">
                            {{right_nav}}
                        </ul>
                        <ul class="nav">
                            {{nav}}
                        </ul>
                    </div><!--/.nav-collapse -->
                </div>
            </div>
        </div>

        <div id="header">
            <div class="narrow">
                <div class="container narrow">
                    <div class="row-fluid">
                        <div id="logo">
                            <a href="{{url_base}}"><img src="{{url_base}}/core/bootstrap/img/logo.png" alt="FSB Polytechnic" /></a>
                        </div>
                    </div>
                </div>
            </div><!--.narrow-->
        </div><!--#header-->
        <hr />
