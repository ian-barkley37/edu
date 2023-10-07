<?php
$header_min = true;
$no_footer = true;
$use_bootstrap_icons = true;
require_once("customer-restrict.php");
require_once("../../inc/includes.php");

$customerClassesInstance = new CustomerClasses();

$gradeLevels = $customerClassesInstance->getGradeLevels();
$subjects = $customerClassesInstance->getSubjects();
$languageVarieties = $customerClassesInstance->getLanguageVarieties();
$platforms = $customerClassesInstance->getPlatforms();
$methodologies = $customerClassesInstance->getMethodologies();

define('META_TITLE', 'Create New Class');
define('META_DESCRIPTION', 'Create a new class by filling out the details.');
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

                    <h4>Create New Class</h4>

                    <form action="path_to_process_form.php" method="post">
                        <div class="form-group">
                            <label for="gradeLevel">Grade Level</label>
                            <select name="grade_id" id="gradeLevel" class="form-control">
                                <?php foreach ($gradeLevels as $grade): ?>
                                    <option value="<?php echo $grade->id; ?>"><?php echo $grade->grade_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- ... Repeat similar blocks for each field ... -->

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select name="subject_id" id="subject" class="form-control">
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject->id; ?>"><?php echo $subject->subject_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="languageVariety">Language Variety</label>
                            <select name="variety_id" id="languageVariety" class="form-control">
                                <?php foreach ($languageVarieties as $variety): ?>
                                    <option value="<?php echo $variety->id; ?>"><?php echo $variety->variety_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="platform">Platform</label>
                            <select name="platform_id" id="platform" class="form-control">
                                <?php foreach ($platforms as $platform): ?>
                                    <option value="<?php echo $platform->id; ?>"><?php echo $platform->platform_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="methodology">Methodology</label>
                            <select name="methodology_id" id="methodology" class="form-control">
                                <?php foreach ($methodologies as $methodology): ?>
                                    <option value="<?php echo $methodology->id; ?>"><?php echo $methodology->methodology_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Create Class</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once("../../inc/footer.php");
?>
