<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database With JQuery</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <link rel="stylesheet"
          href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css">

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h2>Paging with using JQuery</h2>

    <a class="btn btn-primary mb-3" href="add.php" role="button">
        Add New Tourists
    </a>
    <h2>Tourists List</h2>
    <table id="mytable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Create_At</th>
                <th>Update_At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
                include 'connect-database.php';

                $sql = "SELECT * FROM tourists WHERE is_active = 1";
                $records = $conn->query($sql);

                if(!$records){
                    die("Query Failed: " . $conn->error);
                }

               while ($row = $records->fetch_assoc()) {

                    $country = strtolower(trim($row['country']));

                    $countryCodes = [
                        // Asia
                                "afghanistan"=>"af","armenia"=>"am","azerbaijan"=>"az","bahrain"=>"bh","bangladesh"=>"bd","bhutan"=>"bt","brunei"=>"bn","cambodia"=>"kh","china"=>"cn","cyprus"=>"cy","east timor"=>"tl", 
                                "georgia"=>"ge","india"=>"in","indonesia"=>"id","iran"=>"ir","iraq"=>"iq","israel"=>"il","japan"=>"jp","jordan"=>"jo","kazakhstan"=>"kz","kuwait"=>"kw","kyrgyzstan"=>"kg","laos"=>"la",
                                "lebanon"=>"lb","malaysia"=>"my","maldives"=>"mv","mongolia"=>"mn","myanmar"=>"mm","nepal"=>"np","north korea"=>"kp","south korea"=>"kr","oman"=>"om","pakistan"=>"pk","palestine"=>"ps",
                                "philippines"=>"ph","qatar"=>"qa","saudi arabia"=>"sa","singapore"=>"sg","sri lanka"=>"lk","syria"=>"sy","taiwan"=>"tw","tajikistan"=>"tj","thailand"=>"th","turkmenistan"=>"tm",
                                "united arab emirates"=>"ae","uzbekistan"=>"uz","vietnam"=>"vn","yemen"=>"ye",
                                
                        // Africa
                                "algeria"=>"dz","angola"=>"ao", "usa"=>"us","benin"=>"bj","botswana"=>"bw","burkina faso"=>"bf","burundi"=>"bi","cameroon"=>"cm","cape verde"=>"cv","central african republic"=>"cf","chad"=>"td",
                                "comoros"=>"km","democratic republic of the congo"=>"cd","djibouti"=>"dj","egypt"=>"eg","equatorial guinea"=>"gq","eritrea"=>"er","eswatini"=>"sz","ethiopia"=>"et","gabon"=>"ga",
                                "gambia"=>"gm","ghana"=>"gh","guinea"=>"gn","guinea-bissau"=>"gw","ivory coast"=>"ci","kenya"=>"ke","lesotho"=>"ls","liberia"=>"lr","libya"=>"ly","madagascar"=>"mg","malawi"=>"mw",
                                "mali"=>"ml","mauritania"=>"mr","mauritius"=>"mu","morocco"=>"ma","mozambique"=>"mz","namibia"=>"na","niger"=>"ne","nigeria"=>"ng","republic of the congo"=>"cg","rwanda"=>"rw",
                                "sao tome and principe"=>"st","senegal"=>"sn","seychelles"=>"sc","sierra leone"=>"sl","somalia"=>"so","south africa"=>"za","south sudan"=>"ss","sudan"=>"sd","tanzania"=>"tz",
                                "togo"=>"tg","tunisia"=>"tn","uganda"=>"ug","zambia"=>"zm","zimbabwe"=>"zw",

                        // Europe
                                "albania"=>"al","andorra"=>"ad","austria"=>"at","belarus"=>"by","belgium"=>"be","bosnia and herzegovina"=>"ba","bulgaria"=>"bg","croatia"=>"hr","czechia"=>"cz","denmark"=>"dk",
                                "estonia"=>"ee","finland"=>"fi","france"=>"fr","germany"=>"de","greece"=>"gr","hungary"=>"hu","iceland"=>"is","ireland"=>"ie","italy"=>"it","kosovo"=>"xk","latvia"=>"lv",
                                "liechtenstein"=>"li","lithuania"=>"lt","luxembourg"=>"lu","malta"=>"mt","moldova"=>"md","monaco"=>"mc","montenegro"=>"me","netherlands"=>"nl","north macedonia"=>"mk","norway"=>"no",
                                "poland"=>"pl","portugal"=>"pt","romania"=>"ro","russia"=>"ru","san marino"=>"sm","serbia"=>"rs","slovakia"=>"sk","slovenia"=>"si","spain"=>"es","sweden"=>"se","switzerland"=>"ch",
                                "turkey"=>"tr","ukraine"=>"ua","united kingdom"=>"gb","vatican city"=>"va",

                        // North America
                                "antigua and barbuda"=>"ag","bahamas"=>"bs","barbados"=>"bb","belize"=>"bz","canada"=>"ca","costa rica"=>"cr","cuba"=>"cu","dominica"=>"dm","dominican republic"=>"do","el salvador"=>"sv",
                                "grenada"=>"gd","guatemala"=>"gt","haiti"=>"ht","honduras"=>"hn","jamaica"=>"jm","mexico"=>"mx","nicaragua"=>"ni","panama"=>"pa","saint kitts and nevis"=>"kn","saint lucia"=>"lc",
                                "saint vincent and the grenadines"=>"vc","trinidad and tobago"=>"tt","united states of america"=>"us",

                        // South America
                                "argentina"=>"ar","bolivia"=>"bo","brazil"=>"br","chile"=>"cl","colombia"=>"co","ecuador"=>"ec","guyana"=>"gy","paraguay"=>"py","peru"=>"pe","suriname"=>"sr","uruguay"=>"uy","venezuela"=>"ve",

                        // Oceania
                                "australia"=>"au","federated states of micronesia"=>"fm","fiji"=>"fj","kiribati"=>"ki","marshall islands"=>"mh","nauru"=>"nr","new zealand"=>"nz","palau"=>"pw","papua new guinea"=>"pg","samoa"=>"ws",
                                "solomon islands"=>"sb","tonga"=>"to","tuvalu"=>"tv","vanuatu"=>"vu"
                    ];

                    $flag = "";

                    if(array_key_exists($country, $countryCodes)){
                        $code = $countryCodes[$country];
                        $flag = "<img src='https://flagcdn.com/24x18/$code.png' 
                                    style='margin-right:4px;'>";
                    }

                    echo "
                        <tr>
                            <td>{$row['tourist_id']}</td>
                            <td>{$row['tourist_name']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>$flag {$row['country']}</td>
                            <td>{$row['create_at']}</td>
                            <td>{$row['update_at']}</td>
                            <td>
                                <a class='btn btn-sm btn-warning' 
                                href='edit.php?id={$row['tourist_id']}'>Edit</a>

                                <a class='btn btn-sm btn-danger' 
                                href='delete.php?id={$row['tourist_id']}'
                                onclick=\"Are you sure you want to deactivate this tourist?')\">
                                Remove
                                </a>
                            </td>
                        </tr>
                    ";
                }
            ?>
        </tbody>
    </table>

    <script>
        new DataTable('#mytable');
    </script>

</body>
</html>