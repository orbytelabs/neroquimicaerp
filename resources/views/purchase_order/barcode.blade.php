<html>
    <style>
        div.b128{
            border-left: 1px black solid;
            height: 40px;
        }

        .barcode{
            transform: scale(2);
            margin-bottom: 80px;
        }
    </style>
    <body>
        <center style="margin-top: 80px">
            @foreach($barcode as $html)
                {!! $html !!}
            @endforeach
        </center>
    </body>
</html>