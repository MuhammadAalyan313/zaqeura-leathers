<aside class="main-sidebar hidden-print ">
    <section class="sidebar" id="sidebar-scroll">
        <!-- Sidebar Menu-->
@if(auth()->user()->hasPermission('view_products'))
        <ul class="sidebar-menu">
            <li class="active treeview">
                <a class="waves-effect waves-dark" href="#">
                    <i class="icon-speedometer"></i><span> Dashboard</span>
                </a>
            </li>
            <li class="treeview"><a class="waves-effect waves-dark" href="#!"><i class="icon-briefcase"></i><span>
                        Products</span><i class="icon-arrow-down"></i></a>
                <ul class="treeview-menu">
                  @if(auth()->user()->hasPermission('view_products'))
                    <li><a class="waves-effect waves-dark" href="{{ route('admin.products.index') }}"><i class="icon-arrow-right"></i> All
                            Products</a></li>
                  @endif
                  @if(auth()->user()->hasPermission('create_products'))
                    <li><a class="waves-effect waves-dark" href="{{ route('admin.products.create') }}"><i class="icon-arrow-right"></i> Create
                            Products</a></li>
                  @endif
                </ul>
            </li>
        </ul>
@endif
@if(auth()->user()->hasPermission('view_orders'))
        <ul class="sidebar-menu">
            <li class="treeview"><a class="waves-effect waves-dark" href="#!"><i class="icon-briefcase"></i><span>
                        Orders</span><i class="icon-arrow-down"></i></a>
                <ul class="treeview-menu">
                  @if(auth()->user()->hasPermission('view_orders'))
                    <li><a class="waves-effect waves-dark" href="{{ route('admin.orders.index') }}"><i class="icon-arrow-right"></i>
                            All Orders</a></li>
                  @endif
                </ul>
            </li>
        </ul>
@endif

    </section>
</aside>