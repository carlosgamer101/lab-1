<?php
$dom = new DOMDocument();

$html = $dom->loadHTMLFile("doctors-list.html");

var_dump($html);

if ($html) {
    echo "HTML loaded successfully.";
    $table_rows = $dom->getElementsByTagName("tr");
    var_dump($table_rows);
    print "we found " . $table_rows->length . " rows in the table.\n";

    $doctors = []; //array to hold all doctors

    foreach ($table_rows as $index => $row) {
        if ($index != 0) { // Ignore the first row since it is contains the title
            echo "<p>Row $index</p>";
            // var_dump($row->textContent); // Commented out debug
            // @TODO : Get each table data cell
            // @TODO : Assign each of these to a variable
            // row 1 - [td, td, td, td, td, ... td]
            $table_cells = $row->getElementsByTagName('td');
            // var_dump($table_cells);

 $reg_no = $table_cells->item(1)->textContent;
            $address = $table_cells->item(2)->textContent;
            $qualification_raw = trim($table_cells->item(3)->textContent);
            $specialization = $table_cells->item(4)->textContent;
            $sub_specialization = $table_cells->item(5)->textContent;
            $discipline = $table_cells->item(6)->textContent;
            $status = $table_cells->item(7)->textContent;
            $link = $table_cells->item(8)->textContent;

            $full_name = trim($table_cells->item(0)->textContent);



            $full_name = $table_cells->item(0)->textContent;
            $title = get_title($full_name);
            var_dump($quall_array);
            print("<p>$title</p>");

            $qualification_array = get_qualification_array($qualification_raw);
            print("<p>" . json_encode($qualification_array) . "</p>");

            // @TODO 1 : separate the title and name -- variable called title (dr)
            $title = strtok($full_name, ' ') ?: ''; // Extract title (e.g., "Dr")
            $name = trim(str_replace($title, '', $full_name)); // Remaining name
            // Done: Separated title and name
            echo "<p>TODO 1 - Title: $title, Name: $name</p>";

           

            // @TODO 2 : get each qualification individually and store it as a sub array ordered by qualification year
            $qualifications = [];
            $qual_parts = preg_split('/\s+(?=\d{4})/', $qualification_raw); // Split by space before year
            foreach ($qual_parts as $part) {
                if (preg_match('/(\d{4})/', $part, $year_matches)) {
                    $year = $year_matches[0];
                    $qual_name = trim(preg_replace('/\d{4}/', '', $part));
                    $qualifications[$year] = $qual_name;
                }
            }
            ksort($qualifications); // Order by year
            // Done: Qualifications stored as sub-array ordered by year
            echo "<p>TODO 2 - Qualifications: " . json_encode($qualifications) . "</p>";



            // @TODO 3 : If this is empty but the doctor has a masters, fill it from the masters qualification
            $masters_qual = '';
            foreach ($qualifications as $qual) {
                if (stripos($qual, 'masters') !== false) {
                    $masters_qual = $qual;
                    break;
                }
            }
            if (empty($qualifications) && !empty($masters_qual)) {
                $qualifications[key($qualifications) ?: '0000'] = $masters_qual;
            }
            // Done: Filled empty qualifications with masters if available
            echo "<p>TODO 3 - Updated Qualifications: " . json_encode($qualifications) . "</p>";



            // @TODO 4 : Get the number at the end of the url e.g, edit_client.php?client_id=629739 specifically the 629739 save it as a variable (reg_no_actual)
            preg_match('/\d+$/', $link, $reg_no_matches);
            $reg_no_actual = $reg_no_matches[0] ?? '';
            // Done: Extracted number from URL as reg_no_actual
            echo "<p>TODO 4 - Registration Number Actual: $reg_no_actual</p>";

            

            // @TODO 5 : Ensure all the new variable are stored in the doctors array
            $doctors[] = [
                "title" => $title,
                "name" => $name,
                "reg_no" => $reg_no,
                "reg_no_actual" => $reg_no_actual,
                "address" => $address,
                "qualifications" => $qualifications,
                "specialization" => $specialization,
                "sub_specialization" => $sub_specialization,
                "discipline" => $discipline,
                "status" => $status,
                "link" => $link
            ];
            // Done: All new variables stored in doctors array
            echo "<p>TODO 5 - Doctor Data: " . json_encode($doctors[count($doctors) - 1]) . "</p>";


            // @TODO 6 : get the year and the actual degree
            // Using regex to match year and degree pattern (e.g., M.Med(Paed)(2020))
            $qual_array = [];
            if (!is_array($qualification_array)) {
                $qualification_array = [];
            }
            foreach ($qualification_array as $qual) {
                if (preg_match('/^(.+?)\((\d{4})\)$/', $qual['degree'], $matches)) {
                    $degree = trim($matches[1]);
                    $year = $matches[2];
                    $qual_array[] = [
                        'year' => $year,
                        'degree' => $degree
                    ];
                }
            }
            // Done: Extracted year and degree using regex
            echo "<p>TODO 6 - Qualification Details: " . json_encode($qual_array) . "</p>";

            // @TODO 7 : Display this as a table with all the details
            echo "<table border='1'><tr><th>Title</th><th>Name</th><th>Reg No</th><th>Reg No Actual</th><th>Address</th><th>Qualifications</th><th>Specialization</th><th>Sub-Specialization</th><th>Discipline</th><th>Status</th><th>Link</th></tr>";
            echo "<tr><td>$title</td><td>$name</td><td>$reg_no</td><td>$reg_no_actual</td><td>$address</td><td>" . json_encode($qualifications) . "</td><td>$specialization</td><td>$sub_specialization</td><td>$discipline</td><td>$status</td><td>$link</td></tr></table>";
            // Done: Displayed data in a table
        }
    }
    print("we found " . count($doctors) . " doctors in the table.\n");
} else {
    echo "Failed to load HTML.";
}

$paed_count = 0;
    $active_count = 0;
    foreach ($doctors as $doctor) {
        if (stripos($doctor['specialization'], 'Paed') !== false || stripos($doctor['sub_specialization'], 'Paed') !== false) {
            $paed_count++;
        }
        if (strtolower($doctor['status']) === 'active') {
            $active_count++;
        }
    }
    echo "<p>TODO 8 - Statistics: $paed_count Pediatric Specialists, $active_count Active Doctors</p>";
    
/** 
 * separate function to get the title from the full name
 * e.g Dr John Doe -> Dr
 * 
 * 
 * */ 

function get_title($full_name) {
   print("<p>$full_name</p>");
   //getting parts of a string
   //"A", "B", "C" a lone
//    echo substr("A B C", 0, 1); // A
//    echo substr("A B C", 0, 2); // A
//    echo substr("A B C", 0, 3); // A B
//    echo substr("A B C", 0); // A B C
   $title = substr($full_name,0,2);
   return $title;

}

function get_qualification_array($qualification){
    // print("<p>$qualification</p>");
    $qualification_array = explode(",", $qualification);
    $quall_array = [];
    foreach($qualification_array as $qual){
        print("<p>$qual</p>");
        // var_dump($qual);
        $single_qual = explode(")", $qual);
        var_dump($single_qual);
        $last_index = count($single_qual)- 1;
        $year = $single_qual[$last_index];
        print $year;
        $qual_degree = str_replace($year, "", $qual);
        $qual_degree = str_replace("(", "", $qual_degree);
        // print("<p> $year --- $qual_degree</p>");
        $quall_array[] = [
            "degree" => $qual_degree,
            "year" => $year
        ];
    }
    // var_dump($qualification_array);
    return $quall_array;
}
?>