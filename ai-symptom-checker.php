<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pageTitle = "AI Symptom Checker | PetCareHub";
$error = '';
$symptoms = '';
$petId = $_GET['pet_id'] ?? null;
$result = '';

// Fetch pets based on user type
$pets = [];
$autoSelectPetId = null;

if ($_SESSION['user_type'] === 'owner') {
    // For pet owners, fetch only their pets
    $stmt = $conn->prepare("SELECT p.pet_id, p.pet_name, p.animal_type, p.breed, CONCAT(po.first_name, ' ', po.last_name) as owner_name 
                           FROM pets p 
                           JOIN pet_owners po ON p.owner_id = po.id 
                           WHERE p.owner_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $pets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} elseif ($_SESSION['user_type'] === 'vet') {
    // For vets, fetch all patients' pets
    $stmt = $conn->prepare("SELECT DISTINCT p.pet_id, p.pet_name, p.animal_type, p.breed, 
                                   CONCAT(po.first_name, ' ', po.last_name) as owner_name
                           FROM pets p
                           JOIN pet_owners po ON p.owner_id = po.id
                           JOIN appointments a ON p.pet_id = a.pet_id
                           WHERE a.vet_id = ?
                           ORDER BY po.last_name, p.pet_name");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $pets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Auto-select if there's only one pet
if (count($pets) === 1) {
    $autoSelectPetId = $pets[0]['pet_id'];
    if (!isset($_POST['pet_id'])) {
        $_POST['pet_id'] = $autoSelectPetId;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = trim($_POST['symptoms'] ?? '');
    $petId = $_POST['pet_id'] ?? null;
    
    if (empty($symptoms)) {
        $error = 'Please describe your pet\'s symptoms.';
    } elseif (!$petId) {
        $error = 'Please select a pet.';
    } else {
        // In a real implementation, you would call an AI API here
        // This is a simplified example with predefined responses
        
        // Get pet info
        $stmt = $conn->prepare("SELECT pet_name, animal_type FROM pets WHERE pet_id = ?");
        $stmt->bind_param("i", $petId);
        $stmt->execute();
        $pet = $stmt->get_result()->fetch_assoc();
        
        if ($pet) {
            // Simulate AI analysis (replace with actual API call in production)
            $aiResponses = [
                "Based on the symptoms described, your {$pet['animal_type']} might be experiencing a common issue. " .
                "However, I'm an AI and cannot diagnose medical conditions. " .
                "Please consult with a veterinarian for a proper diagnosis.",
                
                "The symptoms you've described for {$pet['pet_name']} could indicate a few different conditions. " .
                "It's important to monitor your pet closely and seek veterinary attention if symptoms persist or worsen.",
                
                "For the safety of {$pet['pet_name']}, I recommend contacting a veterinarian as soon as possible. " .
                "The symptoms you've described could be serious and require professional attention."
            ];
            
            $result = $aiResponses[array_rand($aiResponses)];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .symptom-checker {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .ai-icon {
            font-size: 2.5rem;
            color: #4e73df;
            margin-bottom: 1rem;
        }
        .result-card {
            background: white;
            border-left: 4px solid #4e73df;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
            display: <?php echo $result ? 'block' : 'none'; ?>
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="symptom-checker">
                    <div class="text-center mb-4">
                        <div class="ai-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h2>AI Symptom Checker</h2>
                        <p class="text-muted">Describe your pet's symptoms and get AI-powered insights</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <?php if (!empty($pets)): ?>
                            <?php if (count($pets) > 1): ?>
                                <div class="mb-3">
                                    <label for="pet_id" class="form-label">Select Pet</label>
                                    <select class="form-select" id="pet_id" name="pet_id" required>
                                        <option value="">-- Select a pet --</option>
                                        <?php 
                                        $currentOwner = '';
                                        foreach ($pets as $pet): 
                                            $ownerInfo = ($_SESSION['user_type'] === 'vet') ? 
                                                ' (Owner: ' . htmlspecialchars($pet['owner_name']) . ')' : '';
                                            $petInfo = htmlspecialchars($pet['pet_name']) . 
                                                      ' - ' . ucfirst(htmlspecialchars($pet['animal_type'])) . 
                                                      ($pet['breed'] ? ' (' . htmlspecialchars($pet['breed']) . ')' : '') . 
                                                      $ownerInfo;
                                        ?>
                                            <option value="<?php echo $pet['pet_id']; ?>" <?php echo ($pet['pet_id'] == ($_POST['pet_id'] ?? $petId ?? '')) ? 'selected' : ''; ?>>
                                                <?php echo $petInfo; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="pet_id" value="<?php echo $pets[0]['pet_id']; ?>">
                                <div class="alert alert-info">
                                    <i class="fas fa-paw me-2"></i>
                                    <strong>Pet:</strong> <?php echo htmlspecialchars($pets[0]['pet_name']); ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <input type="hidden" name="pet_id" value="<?php echo htmlspecialchars($petId); ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="symptoms" class="form-label">Describe the symptoms</label>
                            <textarea class="form-control" id="symptoms" name="symptoms" rows="5" 
                                      placeholder="Example: My dog has been vomiting and seems lethargic since yesterday..." 
                                      required><?php echo htmlspecialchars($symptoms); ?></textarea>
                            <div class="form-text">Be as detailed as possible about your pet's symptoms and behavior changes.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i> Analyze Symptoms
                            </button>
                        </div>
                    </form>

                    <?php if ($result): ?>
                        <div class="result-card mt-4">
                            <h5><i class="fas fa-stethoscope me-2 text-primary"></i> AI Analysis</h5>
                            <div class="mt-3">
                                <?php echo nl2br(htmlspecialchars($result)); ?>
                            </div>
                            <div class="mt-3 pt-3 border-top">
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-info-circle me-1"></i> 
                                    This is an AI-generated analysis and should not replace professional veterinary advice.
                                </p>
                                <a href="find-vets.php" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-search-location me-1"></i> Find a Veterinarian
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="alert alert-info mt-4">
                    <h5><i class="fas fa-lightbulb me-2"></i> Tips for Better Results</h5>
                    <ul class="mb-0">
                        <li>Be specific about symptoms and their duration</li>
                        <li>Note any changes in behavior or appetite</li>
                        <li>Mention if symptoms are getting better or worse</li>
                        <li>Include any recent changes in diet or environment</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show loading state when form is submitted
        document.querySelector('form')?.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Analyzing...';
            }
        });
    </script>
</body>
</html>
