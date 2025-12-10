<!-- Header -->
<div class="sm:pb-10 lg:pb-10">
    <div class="site-header responsive">
        <nav class="navbar navbar-light">
            <div class="navbar-left">
                <a class="navbar-brand" href="">
                    <p class="text-2xl text:bold">SLMS Tutorials</p>
                </a>
            </div>
                    
            <div class="navbar-right text-lg">
                
                <ul class="nav navbar-nav float-md-right">
                
                    <li class="nav-item dropdown ">
                        <a href="#" data-toggle="dropdown" aria-expanded="false">
                            <span class="avatar box-120">
                                <i class="fa fa-language"></i> {{ LaravelLocalization::getCurrentLocaleNative() }}
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right animated fadeInUp">
                               @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                    <a rel="alternate" class="dropdown-item" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        {{ $properties['native'] }}
                                    </a>
                               @endforeach
                        </div>
                    </li>
                    <li class="nav-item dropdown ">
                        <a  href="{{ url('login') }}"><i class="fa fa-singIn"></i>{{ \LaravelLocalization::transRoute('message.login_singIn')}}</a>
                    
                    </li>
                    
                </ul>
                <ul class="nav navbar-nav">
                    <li class="nav-item hidden-sm-down">
                        <a class="nav-link toggle-fullscreen" href="#">
                            <i class="ti-fullscreen"></i>
                        </a>
                    </li>
                    
                    
                </ul>
                <div class="header-form float-md-left ml-md-2">
                    <form action="{{ route('posts')}}" method="get">
                        <input type="text" name="searchPost"  value="{{request()->query('searchPost')}}" class="form-control b-a" placeholder="{{\LaravelLocalization::transRoute('message.search_for_posts')}}.">
                        <button type="submit" class="btn bg-white b-a-0">
                            <i class="ti-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
    
</div>


