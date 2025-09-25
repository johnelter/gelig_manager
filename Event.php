<?php
class Event {
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllEvents() {
        $sql = "SELECT * FROM events_table ORDER BY event_id DESC";
        $stmt = $this->conn->query($sql);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function addEvent($event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type) {
        $sql = "INSERT INTO events_table (event_name, event_date, venue, organizer, contact_person, contact_number, event_type) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type]);
    }

    public function deleteEvent($event_id) {
        $sql = "DELETE FROM events_table WHERE event_id = :event_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['event_id' => $event_id]);
    }

    public function updateEvent($event_id, $event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type) {
        $sql = "UPDATE events_table SET event_name=?, event_date=?, venue=?, organizer=?, contact_person=?, contact_number=?, event_type=? WHERE event_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type, $event_id]);
    }

    public function searchEvents($keyword) {
        $search_term = "%" . $keyword . "%";
        $sql = "SELECT * FROM events_table WHERE
                event_name LIKE ? OR
                venue LIKE ? OR
                organizer LIKE ? OR
                contact_person LIKE ? OR
                event_type LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$search_term, $search_term, $search_term, $search_term, $search_term]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>