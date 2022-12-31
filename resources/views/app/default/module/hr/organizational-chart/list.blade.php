@extends('app.default.layout.base')
@section('title', 'چارت سازمانی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('hr.employees.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        چارت سازمانی
                    </a>
                </div>
            </div>
            <div class="content">
                <div id="tree"/>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('AppScript::balkan-org-chart')
    <script>
        OrgChart.SEARCH_PLACEHOLDER = "جستجو در میان کارمندان";
        var chart = new OrgChart(document.getElementById("tree"), {
            mouseScrool: OrgChart.action.ctrlZoom,
            miniMap: true,
            nodeBinding: {
                field_0: "name",
                field_1: "title",
                img_0: "img"
            },
            nodes: [
                { id: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 2, pid: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 3, pid: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 4, pid: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 5, pid: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 6, pid: 1, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 7, pid: 6, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 8, pid: 6, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 9, pid: 6, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 10, pid: 9, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 11, pid: 6, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
                { id: 12, pid: 6, name: "{{ FAKER('full_name') }}", title: "{{ FAKER('employees_position') }}", img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" },
            ],
            menu: {
                pdf: { text: "خروجی PDF" },
                png: { text: "خروجی PNG" },
                svg: { text: "خروجی SVG" },
                csv: { text: "خروجی CSV" },
                json: { text: "خروجی JSON" },
                importCSV: {
                    text: "ایمپورت کاربران از طریق فایل CSV",
                    icon: OrgChart.icon.csv(24,24, '#7A7A7A'),
                    onClick: function(){ chart.importCSV(); }
                },
                importXML: {
                    text: "ایمپورت کاربران از طریق فایل XML",
                    icon: OrgChart.icon.xml(24,24, '#7A7A7A'),
                    onClick: function(){ chart.importXML(); }
                },
                importJSON: {
                    text: "ایمپورت کاربران از طریق فایل JSON",
                    icon: OrgChart.icon.json(24,24, '#7A7A7A'),
                    onClick: function(){ chart.importXML(); }
                },
            },
            nodeMenu: {
                pdf: { text: "خروجی PDF" },
                png: { text: "خروجی PNG" },
                svg: { text: "خروجی SVG" }
            },
            filterBy: {
                title: {
                    'QA Lead': { checked: false, text: 'Leads not working'},
                    'Manager': { checked: false, text: 'Managets not working'},
                    'QA': { checked: true, text: 'QAs are working'},
                },
                name: {},
                city: {
                    'Sofia': { checked: false }
                }
            },
            // template: "olivia",
            // template: "ana",
            template: "ula",
        });
    </script>
@endsection
