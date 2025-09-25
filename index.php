<?php
require_once('connection.php');
require_once('classes/Event.php');

$event = new Event($conn);
$result = $event->getAllEvents();

// Check if a search query has been submitted
if (isset($_GET['keyword']) && !empty(trim($_GET['keyword']))) {
    $result = $event->searchEvents($_GET['keyword']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container pt-5">
        <!-- Search Form -->
        <form method="GET" class="mb-3 d-flex">
            <input type="text" class="form-control me-2" placeholder="Search by name, venue, or organizer"
                name="keyword">
            <button class="btn btn-outline-primary" type="submit">Search</button>
            <a href="index.php" class="btn btn-outline-secondary ms-2">Clear</a>
        </form>

        <button type="button" class="btn btn-primary mb-2 float-end" data-bs-toggle="modal"
            data-bs-target="#insertModal">
            Add Event
        </button>

        <table class="table table-hover table-dark">
            <thead>
                <tr>
                    <th scope="col">Event ID</th>
                    <th scope="col">Event Name</th>
                    <th scope="col">Event Date</th>
                    <th scope="col">Venue</th>
                    <th scope="col">Organizer</th>
                    <th scope="col">Contact Person</th>
                    <th scope="col">Contact Number</th>
                    <th scope="col">Event Type</th>
                    <th scope="col">Date Created</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $event_row): ?>
                    <tr>
                        <th scope="row"><?= $event_row['event_id']; ?></th>
                        <td><?= $event_row['event_name']; ?></td>
                        <td><?= $event_row['event_date']; ?></td>
                        <td><?= $event_row['venue']; ?></td>
                        <td><?= $event_row['organizer']; ?></td>
                        <td><?= $event_row['contact_person']; ?></td>
                        <td><?= $event_row['contact_number']; ?></td>
                        <td><?= $event_row['event_type']; ?></td>
                        <td><?= $event_row['date_created']; ?></td>
                        <td>
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#updateModal<?= $event_row['event_id']?>">Update</button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal<?= $event_row['event_id']?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modals (outside the table loop, inside the page body) -->
    <?php foreach ($result as $event_row): ?>
        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal<?= $event_row['event_id']?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Deletion?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="backend/event_code.php" method="post">
                            <input type="hidden" name="event_id" value="<?= $event_row['event_id'] ?>">
                            <p>Are you sure you want to delete the event '<strong><?= $event_row['event_name'] ?></strong>'?</p>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-danger" name="delete_btn">Confirm Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Update Modal -->
        <div class="modal fade" id="updateModal<?= $event_row['event_id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-m">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">UPDATE EVENT</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="backend/event_code.php" method="post">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['event_name']?>"
                                        placeholder="Event Name" name="event_name">
                                </div>
                                <div class="col-12">
                                    <input type="date" class="form-control" value="<?= $event_row['event_date']?>"
                                        placeholder="Event Date" name="event_date">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['venue']?>"
                                        placeholder="Venue" name="venue">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['organizer']?>"
                                        placeholder="Organizer" name="organizer">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['contact_person']?>"
                                        placeholder="Contact Person" name="contact_person">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['contact_number']?>"
                                        placeholder="Contact Number" name="contact_number">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control" value="<?= $event_row['event_type']?>"
                                        placeholder="Event Type" name="event_type">
                                </div>
                                <input type="hidden" name="event_id" value="<?= $event_row['event_id']?>">
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="btn_update">Save changes</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Insert Modal -->
    <div class="modal fade" id="insertModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-m">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">INSERT NEW EVENT</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="backend/event_code.php" method="post">
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Event Name" name="event_name" required>
                            </div>
                            <div class="col-12">
                                <input type="date" class="form-control" placeholder="Event Date" name="event_date" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Venue" name="venue" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Organizer" name="organizer" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Contact Person" name="contact_person"
                                    required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Contact Number" name="contact_number"
                                    required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Event Type" name="event_type" required>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btn_save">Save Event</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>