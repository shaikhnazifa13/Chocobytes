<?php
include('database.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete_query = "DELETE FROM contact_us WHERE id = '$id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('✅ Message deleted successfully!'); window.location='show_contact.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting message!'); window.location='show_contact.php';</script>";
    }
} else {
    echo "<script>alert('⚠️ No message selected!'); window.location='show_contact.php';</script>";
}
?>
