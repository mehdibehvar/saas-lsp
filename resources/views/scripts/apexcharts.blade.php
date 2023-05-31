<script src="<?= asset('js/plugins/apexcharts/apexcharts.min.js') ?>"></script>
<link rel="stylesheet" href="<?= asset('js/plugins/apexcharts/apexcharts.min.css') ?>">
<script>
    var fa_local = {
        "name": "fa",
        "options": {
            "months": [
                "فروردین",
                "اردیبهشت",
                "خرداد",
                "تیر",
                "مرداد",
                "شهریور",
                "مهر",
                "آبان",
                "آذر",
                "دی",
                "بهمن",
                "اسفند"
            ],
            "shortMonths": [
                // "فرو",
                // "ارد",
                // "خرد",
                // "تیر",
                // "مرد",
                // "شهر",
                // "مهر",
                // "آبا",
                // "آذر",
                // "دی",
                // "بهمـ",
                // "اسفـ"
                "فروردین",
                "اردیبهشت",
                "خرداد",
                "تیر",
                "مرداد",
                "شهریور",
                "مهر",
                "آبان",
                "آذر",
                "دی",
                "بهمن",
                "اسفند"
            ],
            "days": [
                "یکشنبه",
                "دوشنبه",
                "سه شنبه",
                "چهارشنبه",
                "پنجشنبه",
                "جمعه",
                "شنبه"
            ],
            "shortDays": ["ی", "د", "س", "چ", "پ", "ج", "ش"],
            "toolbar": {
                "exportToSVG": "دانلود SVG",
                "exportToPNG": "دانلود PNG",
                "exportToCSV": "دانلود CSV",
                "menu": "منو",
                "selection": "انتخاب",
                "selectionZoom": "بزرگنمایی انتخابی",
                "zoomIn": "بزرگنمایی",
                "zoomOut": "کوچکنمایی",
                "pan": "پیمایش",
                "reset": "بازنشانی بزرگنمایی"
            }
        }
    };
    function generateDayWiseTimeSeries(baseval, count, yrange) {
        var i = 0;
        var series = [];
        while (i < count) {
            var x = baseval;
            var y =
                Math.floor(Math.random() * (yrange.max - yrange.min + 1)) +
                yrange.min;

            series.push([x, y]);
            baseval += 86400000;
            i++;
        }
        console.log(series);
        return series;
    }
</script>
