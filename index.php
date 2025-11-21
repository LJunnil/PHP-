<?php

class department {
    public function dept() {
        return ["IT Department", "HR Department", "Finance Department"];
    }
}

class Employee extends department {
    private $department;

    function __construct() {
        $this->department = $this->dept();
    }

    public function info() {
        return json_encode([
            "name" => $this->name(),
            "salary" => $this->salary(),
            "position" => $this->position(),
            "department" => $this->department[2]
        ]);
    }

    private function name() {
        return "John Doe";
    }

    private function salary() {
        return 50000;
    }

    private function position() {
        return "Web Developer";
    }
}

$employee = new Employee();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Info</title>
</head>
<body>

    <h2>Employee Data</h2>

    <pre id="output"></pre>

    <script>
        let employeeData = <?php echo $employee->info(); ?>;
        console.log(employeeData);

        document.getElementById("output").innerText = JSON.stringify(employeeData, null, 2);
    </script>

</body>
</html>
