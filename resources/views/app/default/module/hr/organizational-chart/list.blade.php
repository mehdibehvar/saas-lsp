@extends('app.default.layout.base')
@section('title', 'چارت سازمانی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-share"></i>
                    <div class="text">
                        <span class="title">چارت سازمانی</span>
                    </div>
                </div>
            </div>
            <div class="content">
                <div id="tree"/></div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('AppScript::balkan-org-chart')
    <script>
        window.onload = function () {
            OrgChart.SEARCH_PLACEHOLDER = "جستجو در میان کارمندان";
            OrgChart.templates.ula.field_0 = '<text style="font-size: 16px;font-weight: 600;font-family: iransansxv, tahoma !important " fill="#1273EB" x="220" y="50" text-anchor="start">{val}</text>';
            OrgChart.templates.ula.field_1 = '<text style="font-size: 14px;font-family: iransansxv, tahoma !important " fill="#525e6b" x="220" y="80" text-anchor="start">{val}</text>';
            OrgChart.templates.ula.img_0 =
                '<clipPath id="ulaImg">'
                + '<circle cx="60" cy="60" r="30"></circle>'
                + '</clipPath>'
                + '<image preserveAspectRatio="xMidYMid slice" clip-path="url(#ulaImg)" xlink:href="{val}" x="30" y="30" width="60" height="60">'
                + '</image>';
            OrgChart.templates.seven_learn = Object.assign({}, OrgChart.templates.ula);
            OrgChart.templates.seven_learn.node = '<rect x="0" y="0" height="120" width="250" fill="#ffffff" stroke-width="1" stroke="#dadddf"></rect>'+
            '<line x1="0" y1="0" x2="250" y2="0" stroke-width="2" stroke="#1273EB"></line>';
            var chart = new OrgChart(document.getElementById("tree"), {
                mouseScrool: OrgChart.action.ctrlZoom,
                scaleInitial: OrgChart.match.boundary,
                miniMap: true,
                collapse: {
                    level: 3,
                    allChildren: true
                },
                nodeBinding: {
                    field_0: "full_name",
                    field_1: "position",
                    img_0: "img"
                },
                editForm: {
                    generateElementsFromFields: false,
                    elements: [
                        { type: 'textbox', label: 'نام و نام خانوادگی', binding: 'full_name'},
                        { type: 'textbox', label: 'پوزیشن شغلی', binding: 'position'},
                        { type: 'textbox', label: 'دپارتمان', binding: 'department'},
                        { type: 'textbox', label: 'نوع قرارداد', binding: 'contract'},
                        { type: 'textbox', label: 'موبایل', binding: 'mobile'},
                        { type: 'textbox', label: 'آدرس', binding: 'address'},
                    ],
                    buttons:  {
                        edit: {
                            icon: OrgChart.icon.edit(20,20,'#fff'),
                            text: 'Edit',
                            hideIfEditMode: true,
                            hideIfDetailsMode: true,
                        },
                        share: {
                            icon: OrgChart.icon.share(20,20,'#fff'),
                            text: 'Share'
                        },
                        pdf: {
                            icon: OrgChart.icon.pdf(20,20,'#fff'),
                            text: 'Save as PDF'
                        },
                        remove: null,
                    }
                },
                menu: {
                    pdf: {text: "خروجی PDF"},
                    png: {text: "خروجی PNG"},
                    svg: {text: "خروجی SVG"},
                    csv: {text: "خروجی CSV"},
                    json: {text: "خروجی JSON"},
                    importCSV: {
                        text: "ایمپورت کاربران از طریق فایل CSV",
                        icon: OrgChart.icon.csv(24, 24, '#7A7A7A'),
                        onClick: function () {
                            chart.importCSV();
                        }
                    },
                    importXML: {
                        text: "ایمپورت کاربران از طریق فایل XML",
                        icon: OrgChart.icon.xml(24, 24, '#7A7A7A'),
                        onClick: function () {
                            chart.importXML();
                        }
                    },
                    importJSON: {
                        text: "ایمپورت کاربران از طریق فایل JSON",
                        icon: OrgChart.icon.json(24, 24, '#7A7A7A'),
                        onClick: function () {
                            chart.importXML();
                        }
                    },
                },
                nodeMenu: {
                    pdf: {text: "خروجی PDF"},
                    png: {text: "خروجی PNG"},
                    svg: {text: "خروجی SVG"}
                },
                filterBy: {
                    position:{},
                    address:{},
                    department:{},
                    contract:{},
                },
                tags: {
                    seven_learn: {
                        template: "seven_learn"
                    },
                    filter: {
                        template: 'dot'
                    }
                },
                toolbar: {
                    fullScreen: true,
                    zoom: true,
                    fit: true,
                    expandAll: true
                },
                // template: "olivia",
                // template: "ana",
                template: "ula",
            });

            chart.load([
                {
                    id: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 2,
                    pid: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 3,
                    pid: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 4,
                    pid: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 5,
                    pid: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 6,
                    pid: 1,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 7,
                    pid: 6,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 8,
                    pid: 6,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 9,
                    pid: 6,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 10,
                    pid: 9,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 11,
                    pid: 6,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
                {
                    id: 12,
                    pid: 6,
                    tags: ["seven_learn"],
                    full_name: "{{ FAKER('full_name') }}",
                    mobile: "{{ FAKER('mobile') }}",
                    position: "{{ FAKER('employees_position_fa') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                    img: "{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                },
            ])
        }
    </script>
@endsection
