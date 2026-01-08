@extends('layouts.app')

@section('title','eco-bazar')

@section('content')

        <div class="header-middle">
            <div class="container">
                <div class="header-middle-wrap">
                    <div class="brand-area">
                        <a href="" class="brand-logo">
                            <img class="brand-image" src="logo.svg" alt="">
                        </a>
                    </div>

                    <div class="search-area">
                            <form action="#" method="get">
                                <div class="search-wrap">
                                    <div class="form-group">
                                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                        <input type="text" class="form-control" id="search" name="search"
                                            placeholder="Search Here" />
                                        <button type="submit" class="search-btn">Search</button>
                                    </div>
                                </div>
                            </form>
                    </div>

                    <div class="header-right">
                        <div class="wishlist single-btn">
                            <a href="wishlist.html" class="wishlist-btn header-btn">
                                <div class="btn-left">
                                    <i class="btn-icon bi-heart"></i>
                                    <span class="count wishListCuntFromController">10</span>
                                </div>
                                <div class="btn-right">
                                    <span class="btn-text">Wishlist</span>
                                    <span class="item-count wishListCuntFromController">0
                                        items</span>
                                </div>
                            </a>
                        </div>
                        
                        <div class="cart single-btn">
                            <a data-bs-toggle="offcanvas" href="#cartOffcanvasSidebar" role="button"
                                aria-controls="cartOffcanvasSidebar" class="cart-btn header-btn">
                                <div class="btn-left">
                                    <i class="btn-icon bi bi-bag"></i>
                                    <span class="count totalCountItem">2</span>
                                </div>
                                <div class="btn-right">
                                    <span class="btn-text">Your Cart</span>
                                    <span class="price totalAmount">
                                        $ 540</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>  
        </div>

        <div class="header-bottom">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container">  
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon icon"></span>
                    </button> 
                                       
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        
                            <li class="nav-item dropdown pe-2">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Home
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Home-1</a></li>
                                    <li><a class="dropdown-item" href="#">Home-2</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Shop
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">shop-1</a></li>
                                    <li><a class="dropdown-item" href="#">shop-2</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Page
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">page-1</a></li>
                                    <li><a class="dropdown-item" href="#">page-2</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Blog
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">blog-1</a></li>
                                    <li><a class="dropdown-item" href="#">blog-2</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Contact Us</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">About Us</a>
                            </li>
                        </ul>
                        <div class="navbar-text">
                            <span><i class="bi bi-telephone"></i></span>
                            <span>(218) 555 0114</span>
                        </div>
                    </div>
                </div>
            </nav>
        </div>      
    </header>
    

    <div class="hero-section container">
        <div class="left-box">
            <div class="text-area">
                <h1>Fresh and Healthy <br> Organic Food</h1>
                <div class="text">
                <div class="side-bar"></div>
                <div>
                <p>Sale Up to  <span>30% OFF</span></p>
                <p>Free Shipping on all your order</p>
                </div>
                </div>
                <button>Shop Now <i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <div class="left-box-img">
                <img src="{{ asset('images/hero-left-removebg-preview.png') }}">
            </div>
        </div>
        <div class="right-box">
            <div class="top-box">
                <div class="text-area">
                    <p>SUMMER SALE</p>
                    <h2>75% OFF</h2>
                    <p class="second-p">Only Fruits and Vegetable</p>
                    <a href="" class="right-box-a">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="right-box-img">
                    <img src="{{asset('images/hero-right-box.png')}}" alt="">
                </div>
            </div>
            <div class="bottom-box">
                <div class="text-area">
                    <p>BEST DEAL</p>
                    <h2>Special Products <br> Deal of the Month</h2>
                    <a href="" class="right-box-a">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <section class="container my-5">
        <div class="row text-center">
            <div class="col-md-3">
                <i class="fas fa-truck fa-3x text-success mb-3"></i>
                <h5>Free Shipping</h5>
                <p>On orders over $50</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-undo fa-3x text-success mb-3"></i>
                <h5>Easy Returns</h5>
                <p>30 days return policy</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h5>100% Secure Payment</h5>
                <p>Safe shopping guaranteed</p>
            </div>
            <div class="col-md-3">
                <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                <h5>100% Organic Products</h5>
                <p>Fresh & healthy guaranteed</p>
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Popular Categories</h3>
            <a href="#" class="text-success">View All <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="row">
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://cdn.dribbble.com/userupload/11975309/file/original-20c5695e3420c6d89c259d0afe76574d.jpg?resize=752x&vertical=center" alt="Fresh Fruit">
                    <p class="mt-3 mb-0">Fresh Fruit</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://cdn.dribbble.com/userupload/11975309/file/original-20c5695e3420c6d89c259d0afe76574d.jpg?resize=752x&vertical=center" alt="Fresh Vegetables">
                    <p class="mt-3 mb-0">Fresh Vegetables</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://thumbs.dreamstime.com/b/meat-eggs-nuts-beans-14954672.jpg" alt="Meat & Fish">
                    <p class="mt-3 mb-0">Meat & Fish</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://fbi-reports-file.s3.us-west-2.amazonaws.com/fbi_l/img/featured_images/organic_foods_market-01.webp" alt="Snacks">
                    <p class="mt-3 mb-0">Snacks</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://www.bevindustry.com/ext/resources/issues/2018/January/Purity-Organic-Beverage-Industry.webp?t=1515440727" alt="Beverages">
                    <p class="mt-3 mb-0">Beverages</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://www.organichealthandbeauty.com/wp-content/uploads/2025/07/Beauty-Personal-Care.jpg" alt="Beauty & Health">
                    <p class="mt-3 mb-0">Beauty & Health</p>
                </div>
            </div>
        </div>

        <!-- Additional Categories Row (as seen in screenshot) -->
        <div class="row mt-4">
            <!-- Similar cards for Hot Deals, Baking Needs, etc. You can duplicate and change images/text -->
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>
            <div class="col-md-2 col-6 mb-4">
                <div class="category-card card border-0 shadow-sm p-3">
                    <img src="https://htmlcodex.com/wp-content/uploads/2022/04/organic-food-website-template.jpg" alt="Hot Deals">
                    <p class="mt-3 mb-0">Hot Deals</p>
                </div>
            </div>

            <!-- Add more as needed -->
        </div>
    </section>

        <!-- Ad Banners -->
    <section class="container my-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="banner-ad bg-primary p-5 text-center">
                    <h3>Sale of the Month</h3>
                    <h2>00 : 02 : 18 : 46</h2>
                    <a href="#" class="btn btn-light">Shop Now →</a>
                    <img src="https://media.gettyimages.com/id/1247073860/photo/healthy-fresh-organic-vegetables-in-a-crate-isolated-on-white-background.jpg?s=612x612&w=gi&k=20&c=jEuMpX9tLvyQsm3S-bGO9p2pCTVGaCiBK8d-dJp5TK8=" alt="Vegetables" class="img-fluid mt-3">
                </div>
            </div>
            <div class="col-md-4">
                <div class="banner-ad bg-dark p-5 text-center">
                    <h3>85% FAT FREE</h3>
                    <h2>Low-Fat Meat</h2>
                    <h4>Started at $79.99</h4>
                    <a href="#" class="btn btn-light">Shop Now →</a>
                    <img src="https://koshermeatstore.com/cdn/shop/products/Serving_suggestion_Minute_Steak_2_400x@2x.jpg?v=1737667067" alt="Meat" class="img-fluid mt-3">
                </div>
            </div>
            <div class="col-md-4">
                <div class="banner-ad bg-warning p-5 text-center text-dark">
                    <h3>SUMMER SALE</h3>
                    <h2>100% Fresh Fruit</h2>
                    <h4>Up to 64% OFF</h4>
                    <a href="#" class="btn btn-dark">Shop Now →</a>
                    <img src="https://images.sbs.com.au/dims4/default/6ab3fea/2147483647/strip/true/crop/700x394+0+45/resize/1280x720!/quality/90/?url=http%3A%2F%2Fsbs-au-brightspot.s3.amazonaws.com%2Fdrupal%2Fyourlanguage%2Fpublic%2F9845bf4d-f531-4e21-b1a0-ca5c47657bfb.jpeg&imwidth=1280" alt="Fruits" class="img-fluid mt-3">
                </div>
            </div>
        </div>
    </section>
@endsection
    
