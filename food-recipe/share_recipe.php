<?php
require_once 'config/auth.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}
require_once 'config/database.php';
require_once 'includes/MealAPI.php';

$mealAPI = new MealAPI($conn);

// Get categories and areas for the form dropdowns
$categoriesData = $mealAPI->getCategories();
$areasData = $mealAPI->getAreas();

// Handle form submission response message
$success = isset($_GET['success']) && $_GET['success'] == 1;
$error = isset($_GET['error']) ? $_GET['error'] : '';

include 'includes/header.php';
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-lg">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top">
                    <h2 class="mb-0"><i class="fas fa-file-signature me-2"></i>Share Your Recipe</h2>
                    <p class="mb-0 mt-2 text-light">Have a delicious recipe? Share it with the community!</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> Your recipe has been successfully shared!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="process_recipe.php" method="POST" enctype="multipart/form-data">
                        
                        <!-- Recipe Name -->
                        <div class="mb-4">
                            <label for="recipeName" class="form-label fw-bold">Recipe Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="recipeName" name="name" required placeholder="e.g. Homemade Spaghetti Carbonara">
                        </div>

                        <!-- Category and Cuisine -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="" selected disabled>Select Category</option>
                                    <?php 
                                    if(isset($categoriesData['categories'])) {
                                        foreach($categoriesData['categories'] as $cat) {
                                            $catName = htmlspecialchars($cat['strCategory']);
                                            echo "<option value=\"$catName\">$catName</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="area" class="form-label fw-bold">Cuisine / Area <span class="text-danger">*</span></label>
                                <select class="form-select" id="area" name="area" required>
                                    <option value="" selected disabled>Select Cuisine</option>
                                    <?php 
                                    if(isset($areasData['meals'])) {
                                        foreach($areasData['meals'] as $area) {
                                            $areaName = htmlspecialchars($area['strArea']);
                                            echo "<option value=\"$areaName\">$areaName</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Image & YouTube -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="recipeImage" class="form-label fw-bold">Recipe Image <span class="text-danger">*</span></label>
                                <input class="form-control" type="file" id="recipeImage" name="image" accept="image/jpeg, image/png, image/jpg" required>
                                <div class="form-text">Upload a mouth-watering photo of your dish (JPG/PNG).</div>
                            </div>
                            <div class="col-md-6">
                                <label for="youtubeLink" class="form-label fw-bold">YouTube Video Link <small class="text-muted">(Optional)</small></label>
                                <input type="url" class="form-control" id="youtubeLink" name="youtube_link" placeholder="https://youtube.com/watch?v=...">
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="mb-4">
                            <label for="instructions" class="form-label fw-bold">Instructions <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="instructions" name="instructions" rows="8" required placeholder="Step 1: Boil the water...&#10;Step 2: Add salt..."></textarea>
                            <div class="form-text">Describe the steps clearly.</div>
                        </div>

                        <!-- Ingredients -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ingredients <span class="text-danger">*</span></label>
                            <div id="ingredients-container">
                                <!-- First ingredient row is static -->
                                <div class="row g-2 mb-2 ingredient-row">
                                    <div class="col-7">
                                        <input type="text" class="form-control" name="ingredients[]" placeholder="Ingredient name (e.g. Pasta)" required>
                                    </div>
                                    <div class="col-4">
                                        <input type="text" class="form-control" name="measures[]" placeholder="Measure (e.g. 500g)" required>
                                    </div>
                                    <div class="col-1 text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle d-none remove-ingredient" title="Remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row g-2 mb-2 ingredient-row">
                                    <div class="col-7">
                                        <input type="text" class="form-control" name="ingredients[]" placeholder="Ingredient name (e.g. Eggs)">
                                    </div>
                                    <div class="col-4">
                                        <input type="text" class="form-control" name="measures[]" placeholder="Measure (e.g. 3 large)">
                                    </div>
                                    <div class="col-1 text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-ingredient" title="Remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- Add MORE button -->
                            <div class="mt-2 text-start">
                                <button type="button" id="add-ingredient" class="btn btn-sm btn-outline-primary shadow-sm text-decoration-none">
                                    <i class="fas fa-plus me-1"></i> Add Another Ingredient
                                </button>
                                <span class="form-text ms-2 d-none d-md-inline">You can add up to 20 ingredients.</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg p-3 fw-bold shadow">
                                <i class="fas fa-paper-plane me-2"></i> Publish Recipe
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('ingredients-container');
    const addButton = document.getElementById('add-ingredient');
    
    // Add new ingredient
    addButton.addEventListener('click', function() {
        const rows = container.querySelectorAll('.ingredient-row');
        if (rows.length >= 20) {
            alert("You can only add up to 20 ingredients.");
            return;
        }
        
        const newRow = document.createElement('div');
        newRow.className = 'row g-2 mb-2 ingredient-row';
        newRow.innerHTML = `
            <div class="col-7">
                <input type="text" class="form-control" name="ingredients[]" placeholder="Ingredient name">
            </div>
            <div class="col-4">
                <input type="text" class="form-control" name="measures[]" placeholder="Measure">
            </div>
            <div class="col-1 text-center">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-ingredient" title="Remove">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
        
        // Attach event listener to new remove button
        attachRemoveEvent(newRow.querySelector('.remove-ingredient'));
    });
    
    // Attach event listeners to existing remove buttons
    const removeButtons = document.querySelectorAll('.remove-ingredient');
    removeButtons.forEach(attachRemoveEvent);
    
    function attachRemoveEvent(button) {
        button.addEventListener('click', function() {
            const rows = document.querySelectorAll('.ingredient-row');
            if (rows.length > 1) { // ensure at least 1 remains
                this.closest('.ingredient-row').remove();
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
