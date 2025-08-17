<!-- connect file -->
<?php
session_start();

?>


<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>iTech Cart</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" type="text/css" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <!-- fonts -->
      <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
      <!-- font awesome -->
      <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
      <!--  -->
      <!-- owl stylesheets -->
      <link href="https://fonts.googleapis.com/css?family=Great+Vibes|Poppins:400,700&display=swap&subset=latin-ext" rel="stylesheet">
      <link rel="stylesheet" href="css/owl.carousel.min.css">
      <link rel="stylesoeet" href="css/owl.theme.default.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
      <link rel="stylesheet" href="animate.min.css">
<link rel="stylesheet" href="normalize.css">
<link rel="stylesheet" href="icomoon.css">
<link rel="stylesheet" href="css/font-awesome.min.css">
<link rel="stylesheet" href="meanmenu.css">
<link rel="stylesheet" href="owl.carousel.min.css">
<link rel="stylesheet" href="swiper.min.css">
<link rel="stylesheet" href="slick.css">
<link rel="stylesheet" href="jquery.fancybox.min.css">
<link rel="stylesheet" href="jquery-ui.css">
<link rel="stylesheet" href="nice-select.css">

   </head>
   <body>
      <!-- banner bg main start -->
      <div class="banner_bg_main">
         <?php if (isset($_SESSION['message'])): ?>
    <div style="background: #f26522; color: white; padding: 10px; margin-bottom: 10px; text-align:center; font-weight:bold;">
        <?php 
            echo $_SESSION['message']; 
            unset($_SESSION['message']); // remove message after showing
        ?>
    </div>
<?php endif; ?>
         <!-- header top section start -->
         <div class="container">
            <div class="header_section_top">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="custom_menu">
                        <ul>
                           <li><a href="best_sellers.php">Best Sellers</a></li>
                           <li><a href="new_releases.php">New Releases</a></li>
                           <li><a href="all_models.php">All Models</a></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- header top section start -->
         <!-- logo section start -->
         <!-- logo section end -->
         <!-- header section start -->
         <div class="header_section">
            <div class="container">
               <div class="containt_main">
                  <div id="mySidenav" class="sidenav">
                     <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                     <a href="home.php">Home</a>
                     <a href="new_releases.php">New Releases</a>
                     <a href="best_sellers.php">Best Sellers</a>
                     <a href="all_models.php">All Models</a>
                  </div>
                  <span class="toggle_icon" onclick="openNav()"><img src="images/toggle-icon.png" style="margin-left: 18px; margin-top: 8px;"></span>
                  <div class="dropdown">
                     <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">All Category 
                     </button>
                     <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="new_releases.php">New Releases</a>
                        <a class="dropdown-item" href="best_sellers.php">Best Sellers</a>
                        <a class="dropdown-item" href="all_models.php">All Models</a>
                     </div>
                  </div>
                  <div class="main">
                     <!-- Another variation with a button -->
                     <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search this blog">
                        <div class="input-group-append">
                           <button class="btn btn-secondary" type="button" style="background-color: #000000; border-color:#000000 ">
                           <i class="fa fa-search"></i>
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="header_box">
                     <div class="lang_box ">
                        <a href="#" title="Language" class="nav-link" data-toggle="dropdown" aria-expanded="true">
                        <img src="images/flag-uk.png" alt="flag" class="mr-2 " title="United Kingdom"> English <i class="fa fa-angle-down ml-2" aria-hidden="true"></i>
                        </a>
                        <div class="dropdown-menu ">
                           <a href="#" class="dropdown-item">
                           <img src="images/flag-france.png" class="mr-2" alt="flag">
                           French
                           </a>
                        </div>
                     </div>
                     <div class="login_menu">
                     <ul>
                     <li>
  <a href="cart.php">
    <i class="fa fa-shopping-cart" aria-hidden="true" style="color: #050005;"></i>
    <span class="padding_10" style="color: black;">Cart</span>
  </a>
</li>

                           <li><a href="User.php">
                              <i class="fa fa-user" aria-hidden="true" style="color: black;"></i>
                              <span class="padding_10" style="color: black; ">User</span></a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- header section end -->
         <!-- banner section start -->
         <div class="banner_section layout_padding">
            <div class="container">
               <div id="my_slider" class="carousel slide" data-ride="carousel">
                  <div class="carousel-inner">
                     <div class="carousel-item active">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital" style="color: black;">i-Tech <br>Cart</h1>
                              <div class="buynow_bt"><a href="buy_now.php" style="cursor:pointer; color:white; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                     <div class="carousel-item">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital" style="color: black;">i-Tech <br>Cart</h1>
                              <div class="buynow_bt"><a href="buy_now.php" style="cursor:pointer; color:white; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                     <div class="carousel-item">
                        <div class="row">
                           <div class="col-sm-12">
                              <h1 class="banner_taital" style="color: black;">i-Tech <br>Cart</h1>
                              <div class="buynow_bt"><a href="buy_now.php" style="cursor:pointer; color:white; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;">Buy Now</a></div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <a class="carousel-control-prev" href="#my_slider" role="button" data-slide="prev">
                  <i class="fa fa-angle-left"></i>
                  </a>
                  <a class="carousel-control-next" href="#my_slider" role="button" data-slide="next">
                  <i class="fa fa -angle-right"></i>
                  </a>
               </div>
            </div>
         </div>
         <!-- banner section end -->
      </div>
      <!-- banner bg main end -->
      <!-- fashion section start -->
      <div class="fashion_section">
         <div id="main_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
               <div class="carousel-item active">
                  <div class="container">
                     <h1 class="fashion_taital">New Releases</h1>
                     <div class="fashion_section_2">
                        <div class="row">
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 16 (512 GB)</h4>
                                 <p class="price_text">Price  <span style="color: #262626;">₱63,990</span></p>
                                 <div class="tshirt_img"><img src="images/iphone16.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 16 (512 GB)', 63990, '512 GB', 'images/iphone16.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 16 (512 GB)', 63990, '512 GB', 'images/iphone16.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 (128GB)</h4>
                                 <p class="price_text">Price  <span style="color: #262626;">₱47,990</span></p>
                                 <div class="tshirt_img"><img src="images/iphone15.webp"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 (128GB)', 47990, '128GB', 'images/iphone15.webp')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 (128GB)', 47990, '128GB', 'images/iphone15.webp')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 Pro Max (1TB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱108,990</span></p>
                                 <div class="tshirt_img"><img src="images/iphone15pm.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 Pro Max (1TB)', 108990, '1TB', 'images/iphone15pm.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 Pro Max (1TB)', 108990, '1TB', 'images/iphone15pm.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               
               <div class="carousel-item">
                  <div class="container">
                     <h1 class="fashion_taital">New Releases</h1>
                     <div class="fashion_section_2">
                        <div class="row">
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 16 Pro (128 GB)</h4>
                                 <p class="price_text">Price  <span style="color: #262626;">₱76,990</span></p>
                                 <div class="tshirt_img"><img src="images/iphone16pro (2).png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 16 Pro (128 GB)', 76990, '128 GB', 'images/iphone16pro (2).png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 16 Pro (128 GB)', 76990, '128 GB', 'images/iphone16pro (2).png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 16e (128 GB)</h4>
                                 <p class="price_text">Price  <span style="color: #262626;">₱37,490</span></p>
                                 <div class="tshirt_img"><img src="images/iphone16e.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 16e (128 GB)', 37490, '128 GB', 'images/iphone16e.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 16e (128 GB)', 37490, '128 GB', 'images/iphone16e.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 Pro (256 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱59,990</span></p>
                                 <div class="tshirt_img"><img src="images/iphone15pro.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 Pro (256 GB)', 59990, '256 GB', 'images/iphone15pro.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 Pro (256 GB)', 59990, '256 GB', 'images/iphone15pro.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
            <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
            <i class="fa fa-angle-right"></i>
            </a>
         </div>
      </div>
      <!-- fashion section end -->
      <!-- electronic section start -->
      <div class="fashion_section">
         <div id="electronic_main_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
               <div class="carousel-item active">
                  <div class="container">
                     <h1 class="fashion_taital">Best Sellers</h1>
                     <div class="fashion_section_2">
                        <div class="row">
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 Pro Max (1TB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱108,990</span></p>
                                 <div class="electronic_img"><img src="images/iphone15pm.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 Pro Max (1TB)', 108990, '1TB', 'images/iphone15pm.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 Pro Max (1TB)', 108990, '1TB', 'images/iphone15pm.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 13 (128 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱37,990</span></p>
                                 <div class="electronic_img"><img src="images/iphone13.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 13 (128 GB)', 37990, '128 GB', 'images/iphone13.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 13 (128 GB)', 37990, '128 GB', 'images/iphone13.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 11 (128 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱24,990</span></p>
                                 <div class="electronic_img"><img src="images/iphone11.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 11 (128 GB)', 24990, '128 GB', 'images/iphone11.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 11 (128 GB)', 24990, '128 GB', 'images/iphone11.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="carousel-item">
                  <div class="container">
                     <h1 class="fashion_taital">Best Sellers</h1>
                     <div class="fashion_section_2">
                        <div class="row">
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 16 (512 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱63,990</span></p>
                                 <div class="electronic_img"><img src="images/iphone16.png"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 16 (512 GB)', 63990, '512 GB', 'images/iphone16.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 16 (512 GB)', 63990, '512 GB', 'images/iphone16.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 12 (128 GB)</h4>
                                 <p class="price_text">Price  <span style="color: #262626;">₱34,990</span></p>
                                  <img src="images/iphone12.png" style="width: 400px; height: 400px; object-fit: contain;">
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 12 (128 GB)', 34990, '128 GB', 'images/iphone12.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 12 (128 GB)', 34990, '128 GB', 'images/iphone12.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 (128 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱47,990</span></p>
                                 <div class="electronic_img"><img src="images/iphone15.webp"></div>
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 (128 GB)', 47990, '128 GB', 'images/iphone15.webp')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 (128 GB)', 47990, '128 GB', 'images/iphone15.webp')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="carousel-item">
                  <div class="container">
                     <h1 class="fashion_taital">Best Sellers</h1>
                     <div class="fashion_section_2">
                        <div class="row">
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 14 (256 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱52,990.00</span></p>
                                 <img src="images/iphone 14.png" style="width: 400px; height: 400px; object-fit: contain;">
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 14 (256 GB)', 52990, '256 GB', 'images/iphone 14.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 14 (256 GB)', 52990, '256 GB', 'images/iphone 14.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 12 Pro Max (128 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱70,990</span></p>
                                 <img src="images/iphone12pm.webp" style="width: 400px; height: 400px; object-fit: contain;">
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 12 Pro Max (128 GB)', 70990, '128 GB', 'images/iphone12pm.webp')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 12 Pro Max (128 GB)', 70990, '128 GB', 'images/iphone12pm.webp')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-sm-4">
                              <div class="box_main">
                                 <h4 class="shirt_text">Iphone 15 Plus (256 GB)</h4>
                                 <p class="price_text"> Price  <span style="color: #262626;">₱66,990</span></p>
                                 <img src="images/iphone15plus.png" style="width: 400px; height: 400px; object-fit: contain;">
                                 <div class="btn_main">
                                    <div class="buy_bt" style="float: left; width: 48%;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleAddToCart(event, 'Iphone 15 Plus (256 GB)', 66990, '256 GB', 'images/iphone15plus.png')">
                                          Add to Cart
                                       </a>
                                    </div>
                                    <div class="buy_bt" style="float: right; width: 48%; text-align: right;">
                                       <a href="#" 
                                          style="cursor:pointer; color:#f26522; font-weight:bold; font-size:14px; font-family:'Poppins', sans-serif;"
                                          onclick="handleBuyNowClick(event, 'Iphone 15 Plus (256 GB)', 66990, '256 GB', 'images/iphone15plus.png')">
                                          Buy Now
                                       </a>
                                    </div>
                                    <div style="clear: both;"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <a class="carousel-control-prev" href="#electronic_main_slider" role="button" data-slide="prev">
            <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#electronic_main_slider" role="button" data-slide="next">
            <i class="fa fa-angle-right"></i>
            </a>
         </div>
      </div>
      <!-- electronic section end -->
      <!-- jewellery  section start -->
      <!-- jewellery  section end -->
      <!-- footer section start -->
      <div class="footer_section layout_padding">
         <div class="container">
            <div class="footer_logo"><a href="index.html"></div>
            <div class="input_bt">
               <input type="text" class="mail_bt" placeholder="itech_cart@gmail.com" name="Your Email">
               <span class="subscribe_bt" id="basic-addon2"><a href="#">Subscribe</a></span>
            </div>
            <div class="footer_menu">
               <ul>
                  <li><a href="#">Best Sellers</a></li>
                  <li><a href="#">New Releases</a></li>
                  <li><a href="#">Customer Service</a></li>
               </ul>
            </div>
            <div class="location_main">Contact Number : <a href="#">09912948281</a></div>
         </div>
      </div>
      <!-- footer section end -->
      <!-- copyright section start -->
      <div class="copyright_section">
         <div class="container">
            <p class="copyright_text"> 2025 All Rights Reserved.<a href="https://html.design"></a></p>
         </div>
      </div>
      <li>
  <a href="cart.php" class="cart-button" style="position: relative; display: inline-block;">
    <i class="fa fa-shopping-cart" aria-hidden="true" style="color: #050005;"></i>
    <span class="padding_10" style="color: black;">Cart</span>
    <span class="cart-badge" style="
      position: absolute;
      top: -5px;
      right: -10px;
      background: red;
      color: white;
      border-radius: 50%;
      font-size: 12px;
      padding: 2px 6px;
      display: none;
    ">0</span>
  </a>
</li>

      <!-- copyright section end -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <script src="js/plugin.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
      <script>
         // Define cartData globally before loading other scripts
         window.cartData = [
             { name: 'Iphone 16 (512 GB)', price: 63990, qty: 0, img: 'images/iphone16.png', colors: ['Black', 'White', 'Blue', 'Pink', 'Natural Titanium', 'Yellow'], selectedColor: 'Black', type: 'New Release' },
             { name: 'Iphone 15 (128GB)', price: 47990, qty: 0, img: 'images/iphone15.webp', colors: ['Black', 'Blue', 'Green', 'Yellow', 'Pink'], selectedColor: 'Black', type: 'New Release' },
             { name: 'Iphone 15 Pro Max (1TB)', price: 108990, qty: 0, img: 'images/iphone15pm.png', colors: ['Black', 'White', 'Blue', 'Natural'], selectedColor: 'Black', type: 'New Release' },
             { name: 'Iphone 16 Pro (128 GB)', price: 76990, qty: 0, img: 'images/iphone16pro (2).png', colors: ['Black Titanium', 'White Titanium', 'Blue Titanium', 'Natural Titanium'], selectedColor: 'Black Titanium', type: 'New Release' },
             { name: 'Iphone 15 Pro (256 GB)', price: 85990, qty: 0, img: 'images/iphone15pro.png', colors: ['Black Titanium', 'White Titanium', 'Blue Titanium', 'Natural Titanium'], selectedColor: 'Black Titanium', type: 'New Release' },
             { name: 'Iphone 15 Plus (256 GB)', price: 66990, qty: 0, img: 'images/iphone15plus.png', colors: ['Black', 'Blue', 'Green', 'Yellow', 'Pink'], selectedColor: 'Black', type: 'New Release' },
             { name: 'Iphone 14 (256 GB)', price: 52990, qty: 0, img: 'images/iphone 14.png', colors: ['Black', 'Blue', 'Purple', 'Red', 'Yellow'], selectedColor: 'Black', type: 'Best Seller' },
             { name: 'Iphone 13 (128 GB)', price: 37990, qty: 0, img: 'images/iphone13.png', colors: ['Black', 'White', 'Blue', 'Pink', 'Red'], selectedColor: 'Black', type: 'Best Seller' },
             { name: 'Iphone 12 (128GB)', price: 34990, qty: 0, img: 'images/iphone12.png', colors: ['Black', 'White', 'Blue', 'Green', 'Red', 'Purple'], selectedColor: 'Black', type: 'Best Seller' },
             { name: 'Iphone 11 (128GB)', price: 24990, qty: 0, img: 'images/iphone11.png', colors: ['Black', 'White', 'Red', 'Green', 'Yellow', 'Purple'], selectedColor: 'Black', type: 'Best Seller' }
         ];
      </script>
      <script src="js/buy_now_handler.js"></script>
      <script>
         // Function to handle Buy Now button clicks
         function handleBuyNowClick(event, productName, price, gb, img) {
             event.preventDefault();
             
             // Helper function to normalize product names for comparison
             const normalizeName = (name) => {
                 return name.toLowerCase().replace(/\s*\([^)]*\)\s*/g, '').trim();
             };
             
             // Find the product in cartData with flexible matching
             const normalizedSearch = normalizeName(productName);
             const productData = window.cartData.find(item => {
                 const itemName = normalizeName(item.name);
                 return itemName === normalizedSearch || 
                        item.name.toLowerCase().includes(normalizedSearch) ||
                        normalizedSearch.includes(itemName);
             });
             
             if (!productData) {
                 console.error('Product not found in cart data:', productName);
                 // Fallback to a basic product with default values
                 const fallbackProduct = {
                     name: productName,
                     price: price,
                     gb: gb || '',
                     img: img || 'images/default-product.jpg',
                     colors: ['Black'],
                     selectedColor: 'Black'
                 };
                 
                 // Show buy now modal with fallback options
                 showBuyNowModal(fallbackProduct, (selectedProduct) => {
                     addToCart(selectedProduct, (response) => {
                         if (response && response.success) {
                             window.location.href = 'checkout.php';
                         } else {
                             console.error('Failed to add product to cart');
                             alert('Failed to add product to cart. Please try again.');
                         }
                     });
                 });
                 return;
             }
             
             // Create product object with available colors from cartData
             const product = {
                 name: productData.name, // Use the name from cartData to ensure consistency
                 price: productData.price || price,
                 gb: gb || productData.gb || '',
                 img: productData.img || img || 'images/default-product.jpg',
                 colors: (productData.colors || ['Black']).map(color => ({
                     name: typeof color === 'string' ? color : color.name
                 })),
                 selectedColor: productData.selectedColor || 'Black'
             };
             
             // Show buy now modal
             showBuyNowModal(product, (selectedProduct) => {
                 // Add to cart via AJAX
                 addToCart(selectedProduct, (response) => {
                     // After adding to cart, redirect to checkout
                     if (response && response.success) {
                         window.location.href = 'checkout.php';
                     } else {
                         console.error('Failed to add product to cart');
                         alert('Failed to add product to cart. Please try again.');
                     }
                 });
             });
         }
         
         // Function to handle Add to Cart button clicks
         function handleAddToCart(event, productName, price, gb, img) {
             event.preventDefault();
             
             // Helper function to normalize product names for comparison
             const normalizeName = (name) => {
                 return name.toLowerCase().replace(/\s*\([^)]*\)\s*/g, '').trim();
             };
             
             // Find the product in cartData with flexible matching
             const normalizedSearch = normalizeName(productName);
             const productData = window.cartData.find(item => {
                 const itemName = normalizeName(item.name);
                 return itemName === normalizedSearch || 
                        item.name.toLowerCase().includes(normalizedSearch) ||
                        normalizedSearch.includes(itemName);
             });
             
             if (!productData) {
                 console.error('Product not found in cart data:', productName);
                 // Fallback to a basic product with default values
                 const fallbackProduct = {
                     name: productName,
                     price: price,
                     gb: gb || '',
                     img: img || 'images/default-product.jpg',
                     colors: ['Black'],
                     selectedColor: 'Black'
                 };
                 
                 // Show color selection with fallback options
                 showColorModal(fallbackProduct, (selectedProduct) => {
                     addToCart(selectedProduct, (response) => {
                         // Show success message with animation
                         const successMsg = document.createElement('div');
                         successMsg.className = 'alert alert-success';
                         successMsg.style.position = 'fixed';
                         successMsg.style.top = '20px';
                         successMsg.style.right = '20px';
                         successMsg.style.zIndex = '9999';
                         successMsg.style.minWidth = '250px';
                         successMsg.style.transition = 'all 0.3s ease';
                         successMsg.style.opacity = '0';
                         successMsg.style.transform = 'translateY(-20px)';
                         successMsg.innerHTML = `
                             <div class="d-flex align-items-center">
                                 <i class="fa fa-check-circle me-2" style="font-size: 1.5rem;"></i>
                                 <div>
                                     <h6 class="mb-0">Added to Cart</h6>
                                     <small>${selectedProduct.name}</small>
                                 </div>
                             </div>
                         `;
                         
                         document.body.appendChild(successMsg);
                         
                         // Trigger reflow
                         void successMsg.offsetWidth;
                         
                         // Animate in
                         successMsg.style.opacity = '1';
                         successMsg.style.transform = 'translateY(0)';
                         
                         // Remove after delay
                         setTimeout(() => {
                             successMsg.style.opacity = '0';
                             successMsg.style.transform = 'translateY(-20px)';
                             setTimeout(() => successMsg.remove(), 300);
                         }, 2000);
                         
                         // Update cart count
                         if (response && response.cartCount !== undefined) {
                             updateCartBadge(response.cartCount);
                         } else {
                             // Fallback: Increment cart count if server response doesn't include it
                             const cartCount = document.querySelector('.cart-badge');
                             if (cartCount) {
                                 const currentCount = parseInt(cartCount.textContent) || 0;
                                 updateCartBadge(currentCount + 1);
                             }
                         }
                     });
                 });
                 return;
             }
             
             // Create product object with available colors from cartData
             const product = {
                 name: productData.name, // Use the name from cartData to ensure consistency
                 price: productData.price || price,
                 gb: gb || productData.gb || '',
                 img: productData.img || img || 'images/default-product.jpg',
                 colors: (productData.colors || ['Black']).map(color => ({
                     name: typeof color === 'string' ? color : color.name
                 })),
                 selectedColor: productData.selectedColor || 'Black'
             };
             
             // Show color selection modal
             showColorModal(product, (selectedProduct) => {
                 // Add to cart via AJAX
                 addToCart(selectedProduct, (response) => {
                     // Show success message with animation
                     const successMsg = document.createElement('div');
                     successMsg.className = 'alert alert-success';
                     successMsg.style.position = 'fixed';
                     successMsg.style.top = '20px';
                     successMsg.style.right = '20px';
                     successMsg.style.zIndex = '9999';
                     successMsg.style.minWidth = '250px';
                     successMsg.style.transition = 'all 0.3s ease';
                     successMsg.style.opacity = '0';
                     successMsg.style.transform = 'translateY(-20px)';
                     successMsg.innerHTML = `
                         <div class="d-flex align-items-center">
                             <i class="fa fa-check-circle me-2" style="font-size: 1.5rem;"></i>
                             <div>
                                 <h6 class="mb-0">Added to Cart</h6>
                                 <small>${selectedProduct.name}</small>
                             </div>
                         </div>
                     `;
                     
                     document.body.appendChild(successMsg);
                     
                     // Trigger reflow
                     void successMsg.offsetWidth;
                     
                     // Animate in
                     successMsg.style.opacity = '1';
                     successMsg.style.transform = 'translateY(0)';
                     
                     // Remove after delay
                     setTimeout(() => {
                         successMsg.style.opacity = '0';
                         successMsg.style.transform = 'translateY(-20px)';
                         setTimeout(() => successMsg.remove(), 300);
                     }, 2000);
                     
                     // Update cart count
                     if (response && response.cartCount !== undefined) {
                         updateCartBadge(response.cartCount);
                     } else {
                         // Fallback: Increment cart count if server response doesn't include it
                         const cartCount = document.querySelector('.cart-badge');
                         if (cartCount) {
                             const currentCount = parseInt(cartCount.textContent) || 0;
                             updateCartBadge(currentCount + 1);
                         }
                     }
                 });
             });
         }

         // Show color selection modal
         function showColorModal(product, callback) {
             // Create radio buttons from the colors array
             const colorRadios = product.colors.map(color => {
                 const checkedAttr = color.name === product.selectedColor ? 'checked' : '';
                 return `
                     <div class="form-check text-left mb-2">
                         <input class="form-check-input" type="radio" name="colorRadio" id="color-${color.name.replace(/\s+/g, '-').toLowerCase()}" value="${color.name}" ${checkedAttr}>
                         <label class="form-check-label" for="color-${color.name.replace(/\s+/g, '-').toLowerCase()}">
                             ${color.name}
                         </label>
                     </div>`;
             }).join('');

             // Create modal HTML with radio buttons
             const modalHtml = `
             <div class="modal" id="add-to-cart-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
                 <div class="modal-dialog" role="document" style="margin-top: 10%;">
                     <div class="modal-content">
                         <div class="modal-header">
                             <h5 class="modal-title">Add to Cart</h5>
                             <button type="button" class="close" onclick="document.getElementById('add-to-cart-modal').remove()">
                                 <span>&times;</span>
                             </button>
                         </div>
                         <div class="modal-body">
                             <div class="row">
                                 <div class="col-md-5 text-center">
                                     <img src="${product.img}" alt="${product.name}" class="img-fluid" style="max-height: 200px;">
                                     <h6 class="mt-2">${product.name}</h6>
                                     <p class="text-muted">₱${product.price.toLocaleString()} ${product.gb ? '| ' + product.gb : ''}</p>
                                 </div>
                                 <div class="col-md-7">
                                     <p class="font-weight-bold mb-3">Available Colors:</p>
                                     ${colorRadios}
                                 </div>
                             </div>
                         </div>
                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" onclick="document.getElementById('add-to-cart-modal').remove()">Cancel</button>
                             <button type="button" class="btn btn-dark" id="confirmAddToCart">
                                 <i class="fa fa-shopping-cart me-2"></i>Add to Cart
                             </button>
                         </div>
                     </div>
                 </div>
             </div>`;

             // Remove any existing modal
             const existingModal = document.getElementById('add-to-cart-modal');
             if (existingModal) {
                 existingModal.remove();
             }

             // Add new modal to the body
             document.body.insertAdjacentHTML('beforeend', modalHtml);

             // Add event listener for the confirm button
             document.getElementById('confirmAddToCart').addEventListener('click', function() {
                 const selectedRadio = document.querySelector('input[name="colorRadio"]:checked');
                 if (!selectedRadio) {
                     alert('Please select a color');
                     return;
                 }
                 
                 const selectedColor = selectedRadio.value;
                 const selectedProduct = { ...product, selectedColor: selectedColor };

                 // Run the callback with selected product
                 callback(selectedProduct);

                 // Clean up modal
                 const modal = document.getElementById('add-to-cart-modal');
                 if (modal) modal.remove();
             });
         }

         // Function to add item to cart via AJAX
         function addToCart(product, callback) {
             const formData = new FormData();
             formData.append('name', product.name);
             formData.append('price', product.price);
             formData.append('gb', product.gb || '');
             formData.append('color', product.selectedColor || '');
             formData.append('qty', '1');
             formData.append('img', product.img || '');
             
             fetch('add_to_cart.php', {
                 method: 'POST',
                 body: formData
             })
             .then(response => response.json())
             .then(data => {
                 if (data.success && typeof callback === 'function') {
                     // Update cart count from server response if available
                     if (data.cartCount !== undefined) {
                         updateCartBadge(data.cartCount);
                     }
                     callback(data);
                 } else {
                     throw new Error(data.message || 'Failed to add item to cart');
                 }
             })
             .catch(error => {
                 console.error('Error:', error);
                 alert('An error occurred while adding the item to cart');
             });
         }

         // Function to update cart badge
         function updateCartBadge(count) {
             const badge = document.querySelector('.cart-badge');
             if (!badge) return;
             badge.textContent = count;
             badge.style.display = count > 0 ? 'block' : 'none';
             localStorage.setItem('cartCount', count);
         }

         // Initialize cart count on page load
         document.addEventListener('DOMContentLoaded', function() {
             // Load initial cart count
             fetch('get_cart_count.php')
                 .then(response => response.json())
                 .then(data => {
                     if (data.success && data.count !== undefined) {
                         updateCartBadge(data.count);
                     }
                 })
                 .catch(error => console.error('Error fetching cart count:', error));
         });
      </script>
   </body>
</html>