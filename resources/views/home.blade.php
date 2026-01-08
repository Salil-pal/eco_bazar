@extends('layouts.app')

@section('content')
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div> --}}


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
@endsection
