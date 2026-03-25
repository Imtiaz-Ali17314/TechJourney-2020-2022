<html>
    <head>
    <meta charset="utf-8"/>
        <title></title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/notonastaliqurdudraft.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    </head>
    <body>
        <div>
            <select name="classlist" id="calsslist" style="width: 150px;">
                
                <option value="">تمہیدیہ</option>
                <option value="">کلاس ششم</option>
                <option value="">کلاس ہفتم</option>
                <option value="">کلاس ہشتم</option>
                <option value="">کلاس نہم سائنس</option>
                <option value="">کلاس نہم آرٹس</option>
                <option value="">کلاس دہم سائنس</option>
                <option value="">کلاس دہم آرٹس</option>
                <option value="">سال اول</option>
                <option value="">سال دوم</option>
                <option value="">سال سوم</option>
                <option value="">سال چہارم</option>
                <option value="">سال پہجم</option>
            </select>
        </div>
        <script>
            $(document).ready(function() {
                $('#calsslist').select2();
            });
        </script>
    </body>
</html>