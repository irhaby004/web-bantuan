 <nav id="sidebar" class="sidebar js-sidebar fixed my-bg">
     <div class="sidebar-content js-simplebar my-bg">
         <a class="sidebar-brand" href="#">
             <span class="align-middle">Panel Administrator</span>
         </a>

         <ul class="sidebar-nav">
             <li class="sidebar-item @if (request()->routeIs('dashboard')) active @endif">
                 <a class="sidebar-link bg-transparent fw-bold" href="{{ route('dashboard') }}">
                     <i class="align-middle fa fa-home"></i> <span class="align-middle">Dashboard</span>
                 </a>
             </li>
             <li class="sidebar-item @if (request()->routeIs('dataset.*')) active @endif">
                 <a class="sidebar-link bg-transparent fw-bold" href="{{ route('dataset.index') }}">
                     <i class="align-middle fa fa-server"></i> <span class="align-middle">Data</span>
                 </a>
             </li>
             @can('view-admin-settings')
                 <li class="sidebar-item @if (request()->routeIs('bobot.*') && (Gate::allows('view-admin-settings') || auth()->user()->isUser())) active @endif">
                     <a class="sidebar-link bg-transparent fw-bold" href="{{ route('bobot.index') }}">
                         <i class="align-middle fa fa-database"></i> <span class="align-middle">Bobot</span>
                     </a>
                 </li>

                 <li class="sidebar-item @if (request()->routeIs('kriteria.*') && (Gate::allows('view-admin-settings') || auth()->user()->isUser())) active @endif">
                     <a class="sidebar-link bg-transparent fw-bold" href="{{ route('kriteria.index') }}">
                         <i class="align-middle fa fa-clipboard-list"></i> <span class="align-middle">Kriteria</span>
                     </a>
                 </li>
             @endcan
         </ul>
     </div>
 </nav>
