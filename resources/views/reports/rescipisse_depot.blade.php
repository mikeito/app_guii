<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Java Printing</title>
    <meta name="author" content="celestine" />
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        p {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 9pt;
            margin: 0pt;
        }

        .s1 {
            color: black;
            font-family: "Bookman Old Style", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 9pt;
        }

        .s2 {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 14.5pt;
        }

        .s3 {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 13.5pt;
        }

        .s4 {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12.5pt;
        }

        .a {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12.5pt;
        }

        .s5 {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12pt;
        }

        .s6 {
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 13pt;
            justify-content: space-evenly;
        }

        li {
            display: block;
        }

        #l1 {
            padding-left: 0pt;
        }

        #l1>li>*:first-child:before {
            content: "• ";
            color: black;
            font-family: "Courier New", monospace;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <p style="text-indent: 0pt;text-align: left;"><br /></p>
    <p style="text-indent: 0pt;text-align: left;"><span>
            <table border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td>
                        <p style="padding-top: 4pt;text-indent: 0pt;text-align: center;">REPUBLIQUE DU CAMEROUN</p>
                        <p style="padding-left: 1pt;text-indent: 0pt;text-align: center;">Paix-Travail-Patrie</p>
                        <p style="padding-top: 2pt;text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="padding-left: 19pt;text-indent: 0pt;line-height: 128%;text-align: center;">AGENCE DE PROMOTION DES PETITES
                            ET MOYENNES ENTREPRISES</p>
                        <p style="text-indent: 0pt;text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 18pt;text-indent: 0pt;text-align: center;">DIRECTION GENERALE</p>
                        <p style="padding-top: 2pt;text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="padding-left: 19pt;text-indent: 0pt;line-height: 128%;text-align: center;">GUICHET UMIQUE DES INCITATIONS
                            A L&#39;INVESTISSEMENT</p>
                            <p style="text-indent: 0pt;line-height: 128%;text-align: center; position:absolute; top: 200px; left: 25px;"><strong>N° RECEPISSE : {{$demande->num_d}}</strong></p></td>

                    </td>
                    <td><img width="127" height="93"
                            src="data:image/jpg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCABdAH8DASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD9UqKKYxPIBxjvQAsnzDFVp5Ut4Szn5fSo9U1GLTLRriZ9iL3/ALx9BWBZahLqWofvBtfaHaPtGvYH3NZSkk7Et/ZOjhbz1DEY9KnA4qDzGSRRgkEcYHH51Bdatb2MbSXMqQxr1ZmAArRKXQSatysvZyaGriZ/inp8s7Q6ZBPqTL1lhT90Pqx6Vmt8TLi5mEUQt1uD/wAu6Nvk/AYwa2dKUVdomU09EelZppGTnNcppl7rGokEy+Qvo8HP8634LORxumuHdx3T5R+VRaxqXVPzU+oo4th+8x+pqUdqkAooooAKKKKAE3ZqOWRVXL9KfXIfEfXzo2krDB/x+3jiC3/3z0rGpP2VNzkROXLG5zvi/wAYIZzcZD28Uvkwxno0vZh7Cuk8KQJb6PFNKd0srb3kfq7HvXgOqSt4r+Jek+F7Nmex04FrnYfmkYY3/j0rS/aP+Plt8P7KPwxpl2lrqM0YWWfvCmOg9GPavPyiFbNsQ5LZaHmfWUk5yPQfHHxot9H1STR9BjGrasFzL8+IbUf3nbtXzf8AEL496SL9YrqaTxzrRbCafBkWcbdsAZ3EetfP/jP4r6jrGnHStLlax0cHdMwbEl0e5duufal8GfE63+HVsZ9F0uJ9ZkGftlwcsg9MY61+s4bI3CLbV2eRWzD2jsmfVXw/8FfEH4gGPUfGGow+H9EYZh0uFvKQL2DJ3r3rRdW8HeCrOOzTVtPhCj5lDjk+3pX5r3/xm8Qa7cNPrN5cau5ORBNcFY1+iitzw/8AE3xBOyjTPBel3hHdtMLE/wDAs81x4jKqtXRyS8th0cxhResWz9K7Px94c1BwlvrFo7eiyAVt29/bXS5hnjlH+wwP8q/PjTvG3jqYhrn4R219F3MVlsP866/w38T5rG6WK68E674SLH/W6exRCfde9eFPLnHZnq08c5PWJ9wbgKPNXOO9eHeHfiPerFCZL1njbG1dQg8tm/EE5Nelab4shvWjS4jktXYdDgqfoa86ph5wZ6MKnOro6ncDS5qNHVkBUgj1Bp69BXOaJ3Fo6UUUiiPOc5rx74n68kHiks+Cml2UlyM/3j0/lXrzMc8dMc18s/tAarJY+IdXhJw09vEF9x82a+fzus6OGc+hw4yp7OBzfwh8WW3h+48WeMtRcKlnbtIM9WLZ4H5V8g+NfFt/448T6lrF8xaW5mLyZP8AAT8tei+O/E8uneFbnSYiY0u5UaQf3gucD9a8fLMvC8jG3n0r9C8OcGll31qX2m2vQ+KrV24ci6sAQwaNWHydfM6L9K9q+Dn7LPir4oPFdtAdL0h+t1MMM49Vru/2UP2aIfGH2bxV4liL6XG+La1deJj/AHj7CvtLw14v8OXGq3vhnSby3OoaSqi4s4iMxA9Bj8K+gzLPZ0XKnQ3PWwWWKSUqp5z8Of2S/Avge3VrjT49Zu1+9Peru59hXr1hoOm6bbrDZWNvBEvAWOMACtEq21gDk9QK851349eFdA8eWfg+8umi167VmgtmTmTHoa+Gq4mtXlzVJM+mp0KVJWjE9JW1iAH7tR+FMe0gZv8AVRlu+VFcZpfxk8M6l4sfww1+LPxAg3CwuRtkceqjuKl+JvxO0f4T+Hptd1+VrfSosLLcBc+Xnpmue77mnKuiOik0Ow2vi1TEh+baBzWcvhHT7ckWUf2eJuWhT/Vt9RUXw+8e6N8TPDFl4g8P30eo6XdJujljrA8b/Hjwh4A8YaV4Y1W/C65qRAtrZFyz5OBVe0kgsdfDp8umkNandBjmD/CtWCX5BkbSeo9KqT6gsNjLdsrBY03sgHzdK898D/Hvwv8AEnU9UsNAuXu7zTX8q7jCcwN71Dd9RpWPVM5ozXI+EfiJp/izWNQ0y3E0V5YAedFNHt6nAIPeuu5qblEWPlr5g/ay8PtFeadqi5AcGJse3Svp8nDcVwfxl8GDxp4Ou7VFH2lV3wt6MK8PN8M6+CnHyOXF0/aUmfmj8UlYTWo3ZO3DL6Vx+lW/2nU7a3IB3zKnPQ5NdZ8W7a4tNca3kys6AxyKeCCK5/wrd2tj4o0ya9/49IblC5/Gv1fhOhLC5DSX90+A5l7VQfc/U6GWz+H3w1s0tolEdvbLFBaKPvsRwg9818cfEM3X7Mf7QPhP4mCK9i0XxEVsPENxKMpvJ+V+vvj8K+h/FY1fxjqvhbVNA1wnQ7JFnW0hthKty2BglieNuP1qj+0L4Iu/j58NrvwpNnTbSd0LTrD5khI6FQcYIPvXxVVy9pLmPvoTSUUux9B2Gow6nawT27JLFKiyKynqpGQa+Kv2kpmi/bj+EUiQh2EEmCByTxivZfgzY+I/g/4FsfDuqX0viVbCMxwX00fluUA4VgM81wHxK+DHiHx18ZvD3xJTWZLG40dMW9itoJA2fqRWZtzm54i/Z28SfEH9pPQPiNfXFvpml6HGY4beEkzXGf75r1r406DZ+JvCUOjalBHc6ffXcUE0UoyGQnBB96db+OdaVXik0iR54lBYgYDVyXxIufFXjLRraPTw+hPHcRziYwCckqc42kjH1rLmO1UGz5z/AGWfEkv7Kfxc8ZfB3xDcOdIkd9T0CV+ro38A9+MYqX4tabIv7Y3wg1PU41kvtQ8+UgjIiGBtx9Otex+NfhTa+O/GfhjxXrOkvPrfh/lJo12rcDjbn05B4rH+I3wOvviH8VfC3xHl8Ry6LfaMQlvpq2gkUpn5ucjtWbrcrsJ0+XQ+opnPkspO0dOmd3Ffn3+zBqWu6B8Uv2jbjw3p0OoajBfK0UBbbu+nFfb03iJ59JVYTKryKY0nWPcQ3rg188fBn9ni/wDgz8RfE/iey8XXd/Lr9x5t7ZyWACn0AO6peIXYzcbI+m/D1rCqQX00McWqXEKGcqADnaCR74JNbw5ryXw94f13UPiVb63feIpp7G3hdYtMjthHGAwxlznkivWlGRW8KimiBo6Go5Bk7WGQR0qakKgnOOabjeVyUvdsfAv7dfw6t9H1+w8Q2kRj+35WfA43Dp/OvlMHbxX6r/tAfCaH4r+ALrS/u3cZ823fvvHQfQ18Hf8ADKvi0+FdU1JoX+2aax8222cuB/d9a/R8mzHCRw6oV9Hc+Lx2Eqe25orQ7j9kX9oWDwLct4e8RXhXT3P7h5Oi19waL498P+IFH2LUbWbPRQ4zX5AtHPbXEqyI3nKeY5Fwy4r1H4d+MLi4Agjk8q5iXh1JVsfWvl+LsPPAf7bTV4eRpQzKWF9yaP1NR45uRsZfbBFOZU7KMe1fBGi/FzxZ4eBe21mfCqQUmJlH1wa9l+EP7RNxdOln4imTbIfkuiAo/KvzDCcTYbE1PZSjZnuUcxo1t0fTIRSPuj8qPLX+6KoaPrVrrdoLizlE0Z7itAHjNfZLVXPWuJsX+6Pyo2Kf4Qfwp1GadgE2L/dH5Umxc/dH5U6ilZAIFUHgAfhS0UUwExSYp1HWgCJ1Yj5SKia13BxhSG6jFWutJnOaBNJ7nzH8eP2OdN+I9zLquiSJpmrYzsUbUY/hXjPwz/Zf8S+G/Ff2HxDYStaS/Kt1aKGwfU5xxX6AEdM9fWkKDkfrXpVMwr1sP9Wqvmj5nmzy7D1Jc8lqfOrfsi2jEhNZuAh6jYOnp1ra8O/sq6DpV1HNeTy36x/djfgV7iilQBkn3NP718hDJcFTqutGGprHBUYbIpaZpFtpNotvawrBGowFUVcAxSg0V7ux3B3oxQetIKAFoooNABRRRQB//9kA" />
                    </td>
                    <td>
                        <p style="padding-top: 4pt;text-indent: 0pt;text-align: center;">REPUBLIC OF CAMEROON</p>
                        <p style="text-indent: 0pt;text-align: center;">Peace-Work-FatherIand</p>
                        <p style="padding-top: 2pt;text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="padding-left: 5pt;text-indent: 0pt;line-height: 128%;text-align: center;">SMALL AND MEDIUM ENTERPRISES
                            PROMOTION AGENCY</p>
                        <p style="text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="text-indent: 0pt;text-align: center;">GENERAL DIRECTORATE</p>
                        <p style="padding-top: 3pt;text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="padding-left: 13pt;text-indent: 0pt;line-height: 128%;text-align: center;">INCENTIVES FOR INVESTMENTS
                            SINGLE DESK</p>
                        <p style="padding-top: 10pt;text-indent: 0pt;text-align: left;"><br /></p>
                        <p style="text-align: right; padding-top: 10pt;text-indent: 0pt; position:absolute; top: 180px; right: 10px;">Yaoundé {{$demande->created_at->formatLocalized('%d %B %Y') }}</p>
                    </td>
                </tr>
            </table>
            
        </span></p>
    
            
        
    <br><br>
    <p class="s2" style="font-weight:bold; padding-top: 1pt;padding-left: 130pt;text-indent: 0pt">RECEPISSE DE DEPOT
        / DEPOSIT RECEIPT</p>
    <p style="padding-top: 7pt;text-indent: 0pt;text-align: left;"><br /></p>
    <p class="s3" style="padding-left: 15pt;text-indent: 0pt;text-align: left;">Demande d&#39;agrément aux avantages
        prévus par la loi n° 2013/004 fixant les incitations à l&#39;investissement privé en République du Cameroun</p><br>
    <p class="s4" style="font-wei padding-top: 10pt;padding-left: 14pt;text-indent: 0pt;text-align: left;">Raison sociale /
        titre du projet : <strong>{{$demande->titre_proj}}</strong>  </p><br>
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;text-align: left;">Noms et prénom du promoteur : <strong>{{$inscrit->nom_dem}}</strong></p><br>
        @if($inscrit->nat_jur=="SARL")
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;text-align: left;">Statut juridique : <strong>
            Société à
            responsabilité limitée ({{$inscrit->nat_jur}})</strong> </p><br>
        @endif
        @if($inscrit->nat_jur=="SA")
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;text-align: left;">Statut juridique : <strong>
            Société Anonyme ({{$inscrit->nat_jur}})</strong> </p><br>
        @endif
        @if($inscrit->nat_jur=="UP")
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;text-align: left;">Statut juridique : <strong>
            Société Uni_personnelle ({{$inscrit->nat_jur}})</strong> </p><br>
        @endif
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;text-align: left;"><strong></strong> Adresse : <strong>{{$inscrit->adresse}}</strong></p><br>
        
    <p class="s4" style="padding-left: 14pt;text-indent: 0pt;line-height: 14pt;text-align: left;"><a
            href="mailto:{{$inscrit->email}}" class="a" target="_blank">Courriel : </a> <strong>{{$inscrit->email}}</strong>
        </p><br>
        <p class="s4" style="padding-left: 14pt;text-indent: 0pt;line-height: 14pt;text-align: left;">
        Téléphone(s) : <strong>{{$inscrit->tel}}</strong></p>
    <p class="s2" style="padding-top: 9pt;padding-left: 14pt;text-indent: 0pt;text-align: left;"><strong>Documents dans le
        dossier:</strong> </p> <br>
    <ul id="l1">
        @foreach ($files as $file)
            <li data-list-text="•">
                <p class="s5" style="padding-top: 3pt;padding-left: 53pt;text-indent: -14pt;text-align: left;">{{$file}}
                </p>
            </li>
            
        @endforeach
        
    </ul>
    <p style="padding-top: 8pt;text-indent: 0pt;text-align: left;"><br /></p>
    <p class="s6" style="padding-left: 322pt;text-indent: 0pt;text-align: left;">Le Directeur du GUII</p>
    <div style="display: inline">
        <p style="margin-left: 50px">ce document a été généré à partir du système d'information du GUII</p>

        <img style="float: right;margin-left: 500px" width="70" height="70"
                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAA+gAAAPoAQMAAAB3bUanAAAABlBMVEUAAAD///+l2Z/dAAACzklEQVR4Xu3dQWvDMAyA0eSf95c3Y7mISLMUOrYWeN8pxtDns8HVdryz7bGNncBq4+z5vdqvwHMb2z9Tp9PpdDqdTqfT6XQ6nU6n049VSc8bTelEdZdOp9PpdDqdTqc30el0Op1Op2/RYFYkc3Uj2n+j0+l0Op1Op9PpdDqdTqfT6fTalgr4L3U6nU6n0+l0Op1Op9PpdDqdHtw/6HQ6nU6n0+l0Op1Op9PpdDp91daerTFfegtMp9PpdDqdTqfT6XQ6nU6n05uGe8MkZX2InqPT6XQ6nU6n0+l0Op1Op9OPm6XDRAv9VvRLdDqdTqfT6XQ6nU6n0+l0erotXHCLZZh9dQzG2U6n0+l0Op1Op9PpY3Q6nU6n0wNpao7QDKul0+l0Op3eRKfT6XQ6nU6n0+n9oIu7cwdCH8xY0ukRnU6n0+l0Op1Op9PpdDp9njcxD6ad51nk5TX6JTqdTqfT6XQ6nU6n0+l0Or0ZZdH1Ipd2P06n0+l0Op1Op9PpdDqdTqfTH6sfLEjduDkQds/wGZ1Op9PpOTqdTqfT6XQ6nU6nr82tPdbZdFsYel3S6XQ6nU6n0+l0Op1Op9Pp9PEf5GbzPhzcKvolOp1Op9PpdDqdTqfT6XQ6PSF3H+L2DwNq9ZkuvUan0+l0Op1Op9PpdDqdTqfPzfNhn+UrCq5+0el0Op1Op9PpdDqdTqfT6fTxPWyRao1epXxlSKc30el0Op1Op9PpdDqdTqfTj1Whj28HKjLPqaXTa3Q6nU6n0+l0Op1Op9Pp9JB+QpoTJb0rXSO+ptPpdDqdTqfT6XQ6nU6n0+n0oapPx3pdp9PpdDqdTqfT6XQ6nU6n0+n166wfLzDPrt3p9IhOp9PpdHpEp9PpdDqdTqfXlnosh2kD0c23wHQ6nU6n0+l0Op1Op9PpdDq9q78j7PUwl0v6JTqdTqfT6XQ6nU6n0+l0Ov14Z19bU+3PR9EPDQAAAABJRU5ErkJggg==" />
    </div>
</body>

</html>
