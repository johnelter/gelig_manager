<?php
// Include the database connection and the Event class
require_once('../connection.php');
require_once('../classes/Event.php');

// Create an instance of the Event class, passing the database connection
$event = new Event($conn);

// Add Event
// This block of code runs when the 'Save Event' button is clicked from the 'insertModal' form.
if (isset($_POST['btn_save'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];
    $organizer = $_POST['organizer'];
    $contact_person = $_POST['contact_person'];
    $contact_number = $_POST['contact_number'];
    $event_type = $_POST['event_type'];

    // Call the addEvent method to insert the new event into the database
    $event->addEvent($event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type);
    
    // Redirect back to the main page to show the updated list of events
    header("Location: ../index.php");
    exit();
}

// Delete Event
// This block handles the deletion of an event when the 'Confirm Delete' button is clicked.
if (isset($_POST['delete_btn'])) {
    $event_id = $_POST['event_id'];

    // Call the deleteEvent method to remove the event record
    $event->deleteEvent($event_id);
    
    // Redirect back to the main page
    header('Location: ../index.php');
    exit();
}

// Update Event
// This block is triggered when the 'Save changes' button is clicked from the update form.
if (isset($_POST['btn_update'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];
    $organizer = $_POST['organizer'];
    $contact_person = $_POST['contact_person'];
    $contact_number = $_POST['contact_number'];
    $event_type = $_POST['event_type'];
    $event_id = $_POST['event_id'];

    // Call the updateEvent method to modify the existing event record
    $event->updateEvent($event_id, $event_name, $event_date, $venue, $organizer, $contact_person, $contact_number, $event_type);
    
    // Redirect back to the main page
    header("Location: ../index.php");
    exit();
}
?>