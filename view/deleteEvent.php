<script>
    const id = new URLSearchParams(location.search).get("id");

    if (confirm("Delete this event?")) {
        fetch("../controller/eventControllerd.php?action=delete&id=" + id, {
            method: "DELETE",

        }).then(r => r.json()).then(res => {
            alert("Deleted");
            location.href = "readEvents.php";
        });
    }
</script>