<!doctype html>

<html lang="{{ app()->getLocale() }}">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta content="Indian School Salalah" name="description" />

        <meta content="Indian School Salalah" name="author" />



        <title>Indian School Salalah</title>



        <!-- App favicon -->

        <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">



        <!-- Bootstrap Css -->

        <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />

        <!-- Icons Css -->

        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- App Css-->

        <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />

        <link href="{{ asset('assets/css/marquee.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    </head>

    <body class="account-pages">



    <!-- Begin page -->

    <!--         <div class="accountbg" style="background: url('assets/images/bg.jpg');background-size: cover;background-position: center;"></div>

           -->





    <div class="page-content p-0">

        <div class="container-fluid p-5" style="background: url('assets/images/bg-home.png');background-size: cover;background-position: top;height: 90vh;">





            <div class="row">

                <div class="col-xl-6 col-md-6">

                    <div class="directory-card">

                        <div class="card-body">

                            <img class="logo1" src="{{ asset('') }}assets/images/logo.png" alt="" height="100">

                        </div>

                    </div>

                </div>

                <div class="col-xl-6 col-md-6">

                    <div class="directory-card float-right">

                        <div class="card-body mt-4">



                            @guest

                            <div class="btn-group1 text-right">

                                <a href="{{ route('login') }}" style="border-top-left-radius: 50px;

    border-bottom-left-radius: 50px;">Alumni Login</a>

                              

                                <a href="{{ route('alumni.register') }}" style="border-radius: 0;">Alumni Register</a>

                              

                                <a style="border-top-right-radius: 50px;

    border-bottom-right-radius: 50px;" href="{{ route('admin.home') }}">Admin Login</a>

                                {{--<a href="dashboard/profile-own.html" style="border-top-right-radius: 50px;

    border-bottom-right-radius: 50px;">View Profile</a>--}}

                            </div>

                            @else

                                <div class="btn-group1 text-right">

                                <a href="{{ route('my.profile', encrypt(Auth::user()->profile->id)) }}" style="border-top-left-radius: 50px;

    border-bottom-left-radius: 50px;">View Profile</a>

                                <a style="border-top-right-radius: 50px;

    border-bottom-right-radius: 50px;" href="{{ route('logout') }}"

                                   onclick="event.preventDefault();

                                                     document.getElementById('logout-form').submit();">

                                    {{ __('Logout') }}

                                </a>



                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">

                                    @csrf

                                </form>

                                </div>

                            @endguest

                        </div>

                    </div>

                </div>

                <!-- end col -->









            </div>

            <!-- end row -->





            <p class="text-center p1">A place to stay connected with your fellow classmates<br/> from <span style="color: #00a2de;

    text-shadow: 1px 2px black;

    font-weight: 500;">Indian School Salalah</span>, Oman.</p>



        </div> <!-- container-fluid -->





        <div class="container-fluid">





            <div class="row">

                <div class="col-xl-12 col-md-6 p-5">



                    <div class="container1">

                        <div class="marquee-sibling">

                            <a href="{{ route('news.events') }}" class="text-white">News and Events</a>

                        </div>

                        <div class="marquee">

                            @if(count($news_and_events))

                            <ul class="marquee-content-items">

                                @foreach($news_and_events as $item)

                                    <li><a href="{{ route('event.view', ($item->slug)) }}" class="text-white">{{ $item->short_description }}</a></li>

                                @endforeach

                            </ul>

                            @endif

                        </div>

                    </div>

                    <div class="clearfix"></div>

                    <form class="app-search search1" action="">

                        <div class="position-relative">

                            <input style="background: #fff;

    box-shadow: 0px 0px 30px #00000020;" type="text" name="name" class="form-control form-control1" placeholder="Find My classmate!">

                            <span class="fa fa-search"></span>

                        </div>

                    </form>

                    @if(request()->has('name'))

                    <h4 class="text-center mt-4"> {{ ($profile_count > 0)?$profile_count.' '.(($profile_count>1?'Matches':'Match').' Found!'):'No Match Found!' }}</h4>

                    @endif

                        <div class="row mt-3 p-2">





                        @if(count($profiles))

                            @foreach($profiles as $profile)

                                <div class="col-xl-3 col-md-6 mt-5 profile-box">

                                    <a href="{{ route('profile.view', encrypt($profile->id)) }}" class="gallery-popup" title="Open Imagination">

                                        <div class="project-item img21">

                                            <div class="overlay-container">

                                                <img src="{{ asset('photos/'.explode(',', $profile->photo)[0]) }}" alt="img" class="gallery-thumb-img ">



                                            </div>

                                        </div>

                                    </a>

                                    <div class="text-center image-text1">

                                        <div class="p-1">

                                            <h4>{{ $profile->name }}</h4>

                                            <hr class="h-bor" />

                                            <p>

                                                <span class="ml-2" style="color: #9fa6ad;">{{ $profile->profession->designation ?? '' }}<br/>Class of {{ $profile->class_year }}</span>

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                            <!-- end col -->

                                @if(count($profiles) && $profile_count > 15)

                                <p class="col-md-12 text-center m-auto load-more-a">

                                    <a type="button" class="load-more btn btn1 btn-outline-primary waves-effect waves-light text-center mt-5" data-totalResult="{{ $profile_count }}">Load More...</a>

                                </p>

                                @endif

                        @endif





                    </div>

                    <!-- end row -->





                </div>

            </div>

            <!-- end col -->

            <div class="row">

                <div class="col-xl-12 col-md-6" style="background-color: #00a2de;">

                    <div class="directory-card">

                        <div class="card-body text-center">

                            <h5 class="mt-0 mb-1 text-white" style="font-size: 27px;font-weight: 600;">Indian School Salalah</h5>

                            <p class="mb-0 text-white">P.O. Box, 2305, Salalah - 211</p>

                            <p class="mb-0 text-white">Sultanate Of Oman.</p>

                            <p class="mb-0 text-white"><b>Office:</b> +968 23235700 | <b>Email:</b> contactus@indianschoolsalalah.com</p>

                            {{-- <p class="mb-0 text-white">For Registration Related Queries Please Contact </br> <strong class="text-white">Mr. Parvinder Singh</strong> on <strong class="text-white">+968 92601164</strong> (WhatsApp)</p> --}}
<p class="mb-0 text-white">
  For Registration Related Queries Please Contact<br/>
  <strong class="text-white">Mr. Mohammad Javed – HoD, Computer Science</strong>  <strong class="text-white">00968-9730 3964</strong><br/>
  <strong class="text-white">Mr. Anto Lalu – HoD, Commerce Department</strong>  <strong class="text-white">00968-9909 4780</strong>
</p>

                            <hr style="border: 1px solid #fff;" />

                            <p class="mb-0 text-white">Copyrights © <a href="#">

                                    <strong class="text-white">Indian School Salalah</strong></a>. Sultanate of Oman All rights reserved.<br/>

                                <span class="font-size-12">Powered by: <u>Megastore</u></span><br />

                                <span class="visitor-counts">

                                    @php

                                        \DB::table('visitor_counts')->update(['count' => DB::raw('count+1')]);

                                        echo \DB::table('visitor_counts')->select('count')->first()->count;

                                    @endphp

                                </span>

                            </p>

                        </div>



                    </div>

                </div>





            </div>

            <!-- end row -->









        </div> <!-- container-fluid -->







    </div>





    <a href="#" id="return-to-top"><i class="fas fa-angle-up"></i></a>

    <!-- Modal -->

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="exampleModalLabel">{{ $popup->title }}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

                <div class="modal-body" style="overflow: scroll;">

                    {!! $popup->description !!}

                @if($popup->show_image)

                        <img class="img-responsive img-thumbnail" src="{{ asset('popup/'.$popup->image) }}" width="600" alt="">

                    @endif

                </div>

                {{--<div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                    <button type="button" class="btn btn-primary">Save changes</button>

                </div>--}}

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->

    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>

    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>

    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>



    <script src="{{ asset('assets/js/script.js') }}"></script>



    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script src="{{ asset('assets/js/marquee.js') }}"></script>

    <script type="text/javascript">

        var popup = "{{ $popup->show_popup }}";

        $(window).on('load', function() {

            if(popup == 1) {

                $('#exampleModal').modal('show');

            }

        });

        $(document).ready(function(){

            createMarquee({

                duration:60000,

                container_class: '.container1',

            });



            //example of overwriting defaults:



            // createMarquee({

            // 		duration:30000,

            // 		padding:20,

            // 		marquee_class:'.example-marquee',

            // 		container_class: '.example-container',

            // 		sibling_class: '.example-sibling',

            // 		hover: false});

            // });

            $(".load-more").on('click',function() {

                var _totalCurrentResult=$(".profile-box").length;

                var name = "{{ $name }}";

                var public_path = "{{ url('/') }}";

                var url = "{{ url('/') }}";

                // Ajax Reuqest

                $.ajax({

                    url: "{{ route('profile-load-more') }}",

                    type:'get',

                    dataType:'json',

                    //async: false,

                    data:{

                        skip:_totalCurrentResult,

                        name:name

                    },

                    beforeSend:function(){

                        $('<div class="spinner">\n' +

                            '                <div class="double-bounce1"></div>\n' +

                            '                <div class="double-bounce2"></div>\n' +

                            '            </div>').insertAfter(".load-more-a");

                        $(".load-more").html('Loading...');

                        $('.tabs').data("loading", true);

                    },

                    success:function(response){

                        var _html='';

                        $.each(response,function(index,value){

                            var str = value.photo1;

                            _html+='<div class="col-xl-3 col-md-6 mt-5 profile-box">\n' +

                                '                                    <a href="'+url+'/profile/view/'+value.encid+'" class="gallery-popup" title="Open Imagination">\n' +

                                '                                        <div class="project-item img21">\n' +

                                '                                            <div class="overlay-container">\n' +

                                '                                                <img src="'+public_path+'/photos/'+value.first_photo+'" alt="img" class="gallery-thumb-img ">\n' +

                                '\n' +

                                '                                            </div>\n' +

                                '                                        </div>\n' +

                                '                                    </a>\n' +

                                '                                    <div class="text-center image-text1">\n' +

                                '                                        <div class="p-1">\n' +

                                '                                            <h4>'+value.name+'</h4>\n' +

                                '                                            <hr class="h-bor" />\n' +

                                '                                            <p>\n' +

                                '                                                <span class="ml-2" style="color: #9fa6ad;">'+value.profile_profession+'<br/>Class of '+value.class_year+'</span>\n' +

                                '                                            </p>\n' +

                                '                                        </div>\n' +

                                '                                    </div>\n' +

                                '                                </div>';

                        });

                        var last_box = $(".profile-box").last();

                        $(_html).insertAfter(last_box);

                        // Change Load More When No Further result

                        var _totalCurrentResult=$(".profile-box").length;

                        var _totalResult=parseInt($(".load-more").attr('data-totalResult'));

                        console.log(_totalCurrentResult);

                        console.log(_totalResult);

                        if(_totalCurrentResult==_totalResult){

                            $(".load-more").remove();

                            $(".spinner").remove();

                        }else{

                            $(".spinner").remove();

                            $(".load-more").html('Load More');

                        }

                        $('.tabs').removeData("loading");

                    },

                    error: function (xhr, status, errorThrown) {

                        //Here the status code can be retrieved like;

                        //xhr.status;

                        //The message added to Response object in Controller can be retrieved as following.

                        //xhr.responseText;

                        $(".spinner").remove();

                        $(".load-more").html('Load More');

                        $('.tabs').removeData("loading");

                    }

                });

            });

        });

    </script>

    </body>

</html>

