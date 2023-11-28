@extends('layouts.base')
@section('title', 'چارت سازمانی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['چارت سازمانی'])
    @endcomponent
@endsection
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
            <div class="content chart-content pb-0 overflow-hidden">
                <div id="balkan-org-chart"/>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('Script::balkan-org-chart')
    <style id="balkan-org-chart-export-style">
        .field_0, .field_1 {
            font-family: iransansxv;
        }
    </style>
    <script>
        window.onload = function () {
            OrgChart.SEARCH_PLACEHOLDER = "جستجو در میان کارمندان";
            OrgChart.templates.olivia.defs += '<style >text {font-family: iransansxv;}</style>'
            OrgChart.templates.olivia.field_0 = '<text style="font-size: 16px;font-weight: 600;direction: rtl;text-align: right" fill="#2d3c4b" x="220" y="50" text-anchor="start" class="field_0">{val}</text>';
            OrgChart.templates.olivia.field_1 = '<text style="font-size: 14px;direction: rtl;text-align: right" fill="#848c95" x="220" y="80" text-anchor="start" class="field_1">{val}</text>';
            OrgChart.templates.olivia.img_0 =
                '<clipPath id="ulaImg">'
                + '<circle cx="60" cy="60" r="30"></circle>'
                + '</clipPath>'
                + '<image preserveAspectRatio="xMidYMid slice" clip-path="url(#ulaImg)" xlink:href="{val}" x="30" y="30" width="60" height="60">'
                + '</image>';
            OrgChart.templates.group.link = '<path stroke-linejoin="round" stroke="#aeaeae" stroke-width="1px" fill="none" d="M{xa},{ya} {xb},{yb} {xc},{yc} L{xd},{yd}" />';
            OrgChart.templates.group.nodeMenuButton = '';
            OrgChart.templates.group.min = Object.assign({}, OrgChart.templates.group);
            OrgChart.templates.group.min.imgs = "{val}";
            OrgChart.templates.group.min.img_0 = "";
            OrgChart.templates.group.min.description = '<text data-width="230" data-text-overflow="multiline" style="font-size: 14px;" fill="#aeaeae" x="125" y="100" text-anchor="middle">{val}</text>';
            '<line x1="0" y1="0" x2="250" y2="0" stroke-width="2" stroke="#1273EB"></line>';
            var chart = new OrgChart(document.getElementById("balkan-org-chart"), {
                template: "olivia",
                mouseScrool: OrgChart.action.ctrlZoom,
                scaleInitial: .9,
                align: OrgChart.align.orientation,
                miniMap: true,
                collapse: {
                    level: 3,
                    allChildren: true
                },
                nodeBinding: {
                    imgs: "img",
                    description: "description",
                    field_0: "name",
                    field_1: "position",
                    img_0: "img",
                },
                editForm: {
                    generateElementsFromFields: false,
                    elements: [
                        {type: 'textbox', label: 'نام و نام خانوادگی', binding: 'name'},
                        {type: 'textbox', label: 'پوزیشن شغلی', binding: 'position'},
                        {type: 'textbox', label: 'دپارتمان', binding: 'department'},
                        {type: 'textbox', label: 'نوع قرارداد', binding: 'contract'},
                        {type: 'textbox', label: 'موبایل', binding: 'mobile'},
                        {type: 'textbox', label: 'آدرس', binding: 'address'},
                    ],
                    buttons: {
                        edit: {
                            icon: OrgChart.icon.edit(20, 20, '#fff'),
                            text: 'Edit',
                            hideIfEditMode: true,
                            hideIfDetailsMode: true,
                        },
                        share: {
                            icon: OrgChart.icon.share(20, 20, '#fff'),
                            text: 'Share'
                        },
                        pdf: {
                            icon: OrgChart.icon.pdf(20, 20, '#fff'),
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
                    details: {text: "جزئیات"},
                    pdf: {text: "خروجی PDF"},
                    png: {text: "خروجی PNG"},
                    svg: {text: "خروجی SVG"}
                },
                tags: {
                    "group": {
                        template: "group",
                    },
                    "devs-group": {
                        subTreeConfig: {
                            columns: 2
                        }
                    },
                    "sales-group": {
                        subTreeConfig: {
                            columns: 1
                        }
                    },
                    "hrs-group": {
                        min: true,
                        subTreeConfig: {
                            columns: 2
                        }
                    },
                },
                toolbar: {
                    fullScreen: true,
                    zoom: true,
                    fit: true,
                    expandAll: true
                },
            });
            chart.on('click', function (sender, args) {
                if (args.node.tags.indexOf("group") != -1) {
                    if (args.node.min) {
                        sender.maximize(args.node.id);
                    } else {
                        sender.minimize(args.node.id);
                    }
                }
                return false;
            });

            chart.on('field', function (sender, args) {
                if (args.node.min) {
                    if (args.name == "img") {
                        var count = args.node.stChildrenIds.length > 5 ? 5 : args.node.stChildrenIds.length;
                        var x = args.node.w / 2 - (count * 32) / 2;
                        for (var i = 0; i < count; i++) {
                            var data = sender.get(args.node.stChildrenIds[i]);
                            args.value += '<image xlink:href="' + data.img + '" x="' + (x + i * 32) + '" y="45" width="32" height="32" ></image>';
                        }
                    }
                }
            });
            var nodes = [
                {
                    id: "managers",
                    name: "مدیران",
                    tags: ["managers-group", "group"],
                    description: "مدیران ارشد"
                },
                {
                    id: "devs",
                    name: "تیم توسعه دهنده",
                    pid: 4, tags: ["devs-group", "group"],
                    description: "بک‌اند، فرانت‌اند، طراح رابط کاربری"
                },
                {
                    id: "sales",
                    name: "تیم فروش",
                    pid: 9,
                    tags: ["sales-group", "group"],
                    description: "فروش و بازاریابی"
                },
                {
                    id: 1,
                    stpid: "managers",
                    name: "{{ FAKER('full_name') }}",
                    position: "CEO",
                    img: "https://cdn.balkan.app/shared/2.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 2,
                    stpid: "managers",
                    name: "{{ FAKER('full_name') }}",
                    position: "Director",
                    img: "https://cdn.balkan.app/shared/anim/1.gif",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 3,
                    stpid: "managers",
                    name: "{{ FAKER('full_name') }}",
                    position: "Shareholder",
                    img: "https://cdn.balkan.app/shared/4.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 4,
                    pid: "managers",
                    name: "{{ FAKER('full_name') }}",
                    position: "سرپرست تیم توسعه دهنده",
                    img: "https://cdn.balkan.app/shared/5.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: "hrs",
                    pid: "managers",
                    name: "تیم منابع انسانی",
                    tags: ["hrs-group", "group"],
                    description: "اعضای تیم منابع انسانی"
                },
                {
                    id: 5,
                    stpid: "hrs",
                    name: "{{ FAKER('full_name') }}",
                    position: "HR",
                    img: "https://cdn.balkan.app/shared/10.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 6,
                    stpid: "hrs",
                    name: "{{ FAKER('full_name') }}",
                    position: "HR",
                    img: "https://cdn.balkan.app/shared/11.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 7,
                    stpid: "hrs",
                    name: "{{ FAKER('full_name') }}",
                    position: "HR",
                    img: "https://cdn.balkan.app/shared/12.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 8,
                    stpid: "hrs",
                    name: "{{ FAKER('full_name') }}",
                    position: "Junior HR",
                    img: "https://cdn.balkan.app/shared/13.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 9,
                    pid: "managers",
                    name: "{{ FAKER('full_name') }}",
                    position: "Manager",
                    img: "https://cdn.balkan.app/shared/12.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 10,
                    stpid: "devs",
                    name: "{{ FAKER('full_name') }}",
                    position: "JS Developer",
                    img: "https://cdn.balkan.app/shared/6.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 11,
                    stpid: "devs",
                    name: "{{ FAKER('full_name') }}",
                    position: "JS Developer",
                    img: "https://cdn.balkan.app/shared/7.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 12,
                    stpid: "devs",
                    name: "{{ FAKER('full_name') }}",
                    position: "node.js Developer",
                    img: "https://cdn.balkan.app/shared/8.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 13,
                    stpid: "devs",
                    name: "{{ FAKER('full_name') }}",
                    position: "C# Developer",
                    img: "https://cdn.balkan.app/shared/9.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 14,
                    stpid: "sales",
                    name: "{{ FAKER('full_name') }}",
                    position: "Sales",
                    img: "https://cdn.balkan.app/shared/13.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                },
                {
                    id: 15,
                    stpid: "sales",
                    name: "{{ FAKER('full_name') }}",
                    position: "Sales",
                    img: "https://cdn.balkan.app/shared/14.jpg",
                    mobile: "{{ FAKER('mobile') }}",
                    address: "{{ FAKER('address') }}",
                    department: "{{ FAKER('department_fa') }}",
                    contract: "{{ FAKER('employees_contract') }}",
                }
            ];


            chart.on('exportstart', function (sender, args) {
                args.styles += '<link href="{{ Vite::asset('resources/assets/css/fonts.css') }}" rel="stylesheet">';
                args.styles += document.getElementById('balkan-org-chart-export-style').outerHTML;
            });
            chart.load(nodes);

            let chart_content = $('.chart-content').height();
            $('.chart-content #balkan-org-chart').css("height", chart_content);
        }
    </script>
@endsection
