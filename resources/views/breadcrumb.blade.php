<div class="row page-titles mx-0">
    <div class="col p-md-0">
        <ol class="breadcrumb">
            @php
                $routeName = request()->route()->getName();
                $breadcrumbItems = explode('.', $routeName);

                $key = array_search('index', $breadcrumbItems);
                unset($breadcrumbItems[$key]);
                $breadcrumbItems = array_values($breadcrumbItems);
            @endphp

            @foreach ($breadcrumbItems as $breadcrumbItem)
                <li class="breadcrumb-item @if($loop->last) {{'active'}} @endif"><a href="javascript:void(0)">{{ucfirst($breadcrumbItem)}}</a></li>
            @endforeach
        </ol>
    </div>
</div>