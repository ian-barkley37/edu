<?php
$header_min = true;
$no_footer = true;
$use_bootstrap_icons = true;
require_once("customer-restrict.php");
require_once("../../inc/includes.php");

$customerClassesInstance = new CustomerClasses();

$classes = $customerClassesInstance->getClassesByCustomerId($_SESSION['id_customer']);


define('META_TITLE', $lang['my_classes_title']);  // Update the title as needed
define('META_DESCRIPTION', $lang['my_classes_title']);  // Update the description as needed
require_once("../../inc/header.php");
?>

<section id="inner-page">
    <div class="container">
        <div class="row">
            <div class="col"><h3><?php echo $lang['welcome_title']." ".$_SESSION['name_customer_name']; ?></h3></div>
        </div>
    </div>
</section>

<section id="panel-area">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                <?php require_once("_customer-sidebar.php");?>
            </div>
            <div class="col">
                <div class="white-card content-panel">

                    <?php
                    if (!empty($_SESSION['action'])) {
                        $alertClass = $_SESSION['action'] === 'error' ? 'danger' : $_SESSION['action'];
                        echo "<div class='alert alert-$alertClass'>{$_SESSION['action_message']}</div>";
                    }
                    ?>

                    <div class="d-flex justify-content-between align-items-center">
                        <h4>Your Classes</h4>
                        <a href="#" class="btn btn-success" data-toggle="modal" data-target="#createClassModal">Create</a>

                    </div>
                    <ul class="list-group">
                        <?php foreach ($classes as $class): ?>
                            <li class="list-group-item">
                                <strong>Grade:</strong> <?php echo $class->grade_name; ?><br>
                                <strong>Subject:</strong> <?php echo $class->subject_name; ?><br>
                                <strong>Language Variety:</strong> <?php echo $class->variety_name; ?><br>
                                <strong>Platform:</strong> <?php echo $class->platform_name; ?><br>
                                <strong>Method:</strong> <?php echo $class->methodology_name; ?><br>

                                <!-- Adding Edit and Delete buttons here -->
                                <a href="edit_class.php?id=<?php echo $class->id; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete_class.php?id=<?php echo $class->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this class?')">Delete</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>


                </div>
            </div>
        </div>
    </div>
</section>



<!-- Create Class Modal -->
<div class="modal fade" id="createClassModal" tabindex="-1" role="dialog" aria-labelledby="createClassModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createClassModalLabel">Create New Class</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="path_to_your_processing_script.php" method="POST">
                <div class="modal-body">

                    <!-- Grade Level -->
                    <div class="form-group">
                        <label for="gradeLevel">Grade Level</label>
                        <select class="form-control" id="gradeLevel" name="grade_id">
                            <?php foreach ($customerClassesInstance->getGradeLevels() as $grade): ?>
                                <option value="<?= $grade->grade_id ?>"><?= $grade->grade_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Subjects -->
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select class="form-control" id="subject" name="subject_id">
                            <?php foreach ($customerClassesInstance->getSubjects() as $subject): ?>
                                <option value="<?= $subject->subject_id ?>"><?= $subject->subject_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Language Varieties -->
                    <div class="form-group">
                        <label for="languageVariety">Language Variety</label>
                        <select class="form-control" id="languageVariety" name="variety_id">
                            <?php foreach ($customerClassesInstance->getLanguageVarieties() as $variety): ?>
                                <option value="<?= $variety->variety_id ?>"><?= $variety->variety_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Platforms -->
                    <div class="form-group">
                        <label for="platform">Platform</label>
                        <select class="form-control" id="platform" name="platform_id">
                            <?php foreach ($customerClassesInstance->getPlatforms() as $platform): ?>
                                <option value="<?= $platform->platform_id ?>"><?= $platform->platform_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Methodologies -->
                    <div class="form-group">
                        <label for="methodology">Methodology</label>
                        <select class="form-control" id="methodology" name="methodology_id">
                            <?php foreach ($customerClassesInstance->getMethodologies() as $methodology): ?>
                                <option value="<?= $methodology->methodology_id ?>"><?= $methodology->methodology_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>




<?php
require_once("../../inc/footer.php");
?>

