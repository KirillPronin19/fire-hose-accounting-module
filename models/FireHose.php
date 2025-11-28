<?php
class FireHose {
    private $conn;
    private $table_name = "fire_hoses";

    public $id;
    public $department_id;
    public $inventory_number;
    public $diameter;
    public $length;
    public $material;
    public $manufacture_date;
    public $pressure_test_date;
    public $next_test_date;
    public $status;
    public $location;
    public $notes;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $sql = "INSERT INTO " . $this->table_name . " 
                (department_id, inventory_number, diameter, length, material, manufacture_date, pressure_test_date, next_test_date, status, location, notes) 
                VALUES 
                (:department_id, :inventory_number, :diameter, :length, :material, :manufacture_date, :pressure_test_date, :next_test_date, :status, :location, :notes)";
        
        $stmt = $this->conn->prepare($sql);
        
        // Устанавливаем department_id по умолчанию
        $this->department_id = 1;
        
        // Очистка данных
        $this->department_id = htmlspecialchars(strip_tags($this->department_id));
        $this->inventory_number = htmlspecialchars(strip_tags($this->inventory_number));
        $this->diameter = htmlspecialchars(strip_tags($this->diameter));
        $this->length = htmlspecialchars(strip_tags($this->length));
        $this->material = htmlspecialchars(strip_tags($this->material));
        $this->manufacture_date = htmlspecialchars(strip_tags($this->manufacture_date));
        $this->pressure_test_date = htmlspecialchars(strip_tags($this->pressure_test_date));
        $this->next_test_date = htmlspecialchars(strip_tags($this->next_test_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        
        // Привязка значений
        $stmt->bindParam(":department_id", $this->department_id);
        $stmt->bindParam(":inventory_number", $this->inventory_number);
        $stmt->bindParam(":diameter", $this->diameter);
        $stmt->bindParam(":length", $this->length);
        $stmt->bindParam(":material", $this->material);
        $stmt->bindParam(":manufacture_date", $this->manufacture_date);
        $stmt->bindParam(":pressure_test_date", $this->pressure_test_date);
        $stmt->bindParam(":next_test_date", $this->next_test_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":notes", $this->notes);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Остальные методы остаются без изменений
    public function read() {
        $sql = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt;
    }

    public function readAll() {
        return $this->read();
    }

    public function readOne() {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->inventory_number = $row['inventory_number'];
            $this->diameter = $row['diameter'];
            $this->length = $row['length'];
            $this->material = $row['material'];
            $this->manufacture_date = $row['manufacture_date'];
            $this->pressure_test_date = $row['pressure_test_date'];
            $this->next_test_date = $row['next_test_date'];
            $this->status = $row['status'];
            $this->location = $row['location'];
            $this->notes = $row['notes'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }

    public function update() {
        $sql = "UPDATE " . $this->table_name . " 
                SET 
                    inventory_number = :inventory_number,
                    diameter = :diameter,
                    length = :length,
                    material = :material,
                    manufacture_date = :manufacture_date,
                    pressure_test_date = :pressure_test_date,
                    next_test_date = :next_test_date,
                    status = :status,
                    location = :location,
                    notes = :notes
                WHERE 
                    id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        $this->inventory_number = htmlspecialchars(strip_tags($this->inventory_number));
        $this->diameter = htmlspecialchars(strip_tags($this->diameter));
        $this->length = htmlspecialchars(strip_tags($this->length));
        $this->material = htmlspecialchars(strip_tags($this->material));
        $this->manufacture_date = htmlspecialchars(strip_tags($this->manufacture_date));
        $this->pressure_test_date = htmlspecialchars(strip_tags($this->pressure_test_date));
        $this->next_test_date = htmlspecialchars(strip_tags($this->next_test_date));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        $stmt->bindParam(":inventory_number", $this->inventory_number);
        $stmt->bindParam(":diameter", $this->diameter);
        $stmt->bindParam(":length", $this->length);
        $stmt->bindParam(":material", $this->material);
        $stmt->bindParam(":manufacture_date", $this->manufacture_date);
        $stmt->bindParam(":pressure_test_date", $this->pressure_test_date);
        $stmt->bindParam(":next_test_date", $this->next_test_date);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":notes", $this->notes);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function search($keywords) {
        $sql = "SELECT * FROM " . $this->table_name . " 
                WHERE 
                    inventory_number LIKE ? OR 
                    location LIKE ? OR 
                    status LIKE ? OR
                    material LIKE ?
                ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";
        
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $keywords);
        
        $stmt->execute();
        return $stmt;
    }
}
?>