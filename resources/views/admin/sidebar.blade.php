<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <div class="new-stic w-100">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin.home')}}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Hi Admin <sup></sup></div>
            </a>

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="{{route('admin.home')}}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Categorys</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('add_category')}}">Add Category</a>
                        <a class="collapse-item" href="{{route('view_category')}}">View category</a>
                        <a class="collapse-item" href="{{route('add_brand')}}">View SubCategory</a>
                        <a class="collapse-item" href="{{route('view_subcategory')}}">View Another SubCategory</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="" data-toggle="collapse" data-target="#collapseThree"
                    aria-expanded="true" aria-controls="collapseThree">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Products</span>
                </a>
                <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('add_product')}}">Add Products</a>
                        <a class="collapse-item" href="{{route('product_show')}}">View Products</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="" data-toggle="collapse" data-target="#collapseFour"
                    aria-expanded="true" aria-controls="collapseFour">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Orders</span>
                </a>
                <div id="collapseFour" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'processing-orders'])}}">
                            Processing Orders
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'in-transit'])}}">
                            In Transit
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'out-for-delivery-orders'])}}">
                            Out for Delivery Orders
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'delivered-orders'])}}">
                            Delivered Orders
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'canceled-orders'])}}">
                            Cancel Orders
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'payment-not-done-orders'])}}">
                            Payment Not Done
                        </a>
                        <a class="collapse-item" href="{{route('order_status', ['slug' => 'all-orders'])}}">
                            All Orders
                        </a>
                    </div>
                </div>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-fw fa-cog"></i>
                    <span>Logout</span></a>
            </li>

    
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>	
            
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline" style="padding-left:40%">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div></div>
        </ul>