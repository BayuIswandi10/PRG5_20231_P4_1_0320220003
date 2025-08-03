<?php
echo
"
    <!DOCTYPE html>
    <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width,initial-scale=1.0'>
            <title>Latihan_PHP_03</title>
        </head>

        <body>
            <p>Saya sedang belajar php</p>
            <p>Belajar PHP hingga jadi master</p>

            <button onClick=fungsisaya()>
            Klik untuk melihat identitas saya
            </button>

            <script>
                function fungsisaya(){
                    if(confirm('Yakin ingin melihat identitas saya?')){
                        biodata();
                    }else{
                        window.location.reload();
                    };
                }

                function biodata(){
                    var body = document.getElementsByTagName('body')[0];
                    var tbl = document.createElement('table');
                    var tblBody = document.createElement('tbody');

                    for (var i = 0; i < 5; i++){
                        var row = document.createElement('tr');
                        for (var j = 0; j < 3; j++) {
                            var cell = document.createElement('td');
                        
                            if( i == 0 && j == 0 )
                            {
                                var cellText = document.createTextNode('NIM');
                            }else if( i == 0 && j == 2 )
                            {
                                var cellText = document.createTextNode('0320200003');
                            }else if( i == 1 && j == 0 )
                            {
                                var cellText = document.createTextNode('Nama');
                            }else if( i == 1 && j == 2 )
                            {
                                var cellText = document.createTextNode('Bayu Iswandi');
                            }else if( i == 2 && j == 0 )
                            {
                                var cellText = document.createTextNode('Tempat, Tanggal Lahir');
                            }else if( i == 2 && j == 2 )
                            {
                                var cellText = document.createTextNode('Cikarang, 10 Agustus 2004');
                            }else if( i == 3 && j == 0 )
                            {
                                var cellText = document.createTextNode('No. HP');
                            }else if( i == 3 && j == 2 )
                            {
                                var cellText = document.createTextNode('08986732800');
                            }else if( i == 4 && j == 0 )
                            {
                                var cellText = document.createTextNode('Moto Hidup');
                            }else if( i == 4 && j == 2 )
                            {
                                var cellText = document.createTextNode('Tetaplah bernafas');
                            }else
                            {
                                var cellText = document.createTextNode(':');
                            }
                                
                            
                            cell.appendChild(cellText);
                            row.appendChild(cell);
                        } 
                        tblBody.appendChild(row);           
                    }
                    tbl.appendChild(tblBody);
                    body.appendChild(tbl);
                    tbl.setAttribute('border', '0');
                }
            </script>
        </body>
    </html>
";
?>