<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
</head>

<body>
    <?php include 'header.php' ?>
    <div class="container-fluid my-4">
        <h2 class="mb-3">Career Applications</h2>

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <input type="text" id="searchInput" class="form-control w-auto" placeholder="Search..." />
            <button class="btn btn-success" id="downloadPdfBtn">Download Full Table as PDF</button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped" id="careerTable">
                <thead>
                    <tr id="tableHead"></tr>
                </thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center" id="pagination"></div>
    </div>

    <?php include 'footer.php' ?>
    <!-- Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="script/list.js"></script>

</body>

</html>