<?php 
// This line includes the shared header, which fixes all navigation and profile modal issues.
include 'php/student_header.php'; 

// --- FETCH ALL NOTICES ---
$academic_notices = [];
$non_academic_notices = [];

// Fetch Academic
$sql_academic = "SELECT title, content, created_at FROM notices WHERE category = 'Academic' ORDER BY created_at DESC";
if($result = mysqli_query($link, $sql_academic)){
    while($row = mysqli_fetch_assoc($result)){
        $academic_notices[] = $row;
    }
}
// Fetch Non-Academic
$sql_non_academic = "SELECT title, content, created_at FROM notices WHERE category = 'Non-Academic' ORDER BY created_at DESC";
if($result = mysqli_query($link, $sql_non_academic)){
    while($row = mysqli_fetch_assoc($result)){
        $non_academic_notices[] = $row;
    }
}
?>
    <title>Notice Board</title>
    <link rel="stylesheet" href="notice_board.css">

    <main class="container my-4">
        <h1 class="text-center fw-bold text-success mb-4">Campus Notice Board</h1>

        <ul class="nav nav-tabs nav-fill mb-4" id="noticeTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab">Academic</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="non-academic-tab" data-bs-toggle="tab" data-bs-target="#non-academic" type="button" role="tab">Non-Academic</button>
            </li>
        </ul>

        <div class="tab-content" id="noticeTabContent">
            <!-- Academic Notices -->
            <div class="tab-pane fade show active" id="academic" role="tabpanel">
                <div class="accordion" id="academicAccordion">
                    <?php if (!empty($academic_notices)): ?>
                        <?php foreach ($academic_notices as $index => $notice): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingAcademic<?php echo $index; ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAcademic<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($notice['title']); ?> 
                                        <span class="ms-auto text-muted" style="font-size: 0.8em;"><?php echo date("d M Y", strtotime($notice['created_at'])); ?></span>
                                    </button>
                                </h2>
                                <div id="collapseAcademic<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#academicAccordion">
                                    <div class="accordion-body">
                                        <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">No academic notices found.</p>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Non-Academic Notices -->
            <div class="tab-pane fade" id="non-academic" role="tabpanel">
                <div class="accordion" id="nonAcademicAccordion">
                     <?php if (!empty($non_academic_notices)): ?>
                        <?php foreach ($non_academic_notices as $index => $notice): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingNonAcademic<?php echo $index; ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNonAcademic<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($notice['title']); ?>
                                        <span class="ms-auto text-muted" style="font-size: 0.8em;"><?php echo date("d M Y", strtotime($notice['created_at'])); ?></span>
                                    </button>
                                </h2>
                                <div id="collapseNonAcademic<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#nonAcademicAccordion">
                                    <div class="accordion-body">
                                        <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">No non-academic notices found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

