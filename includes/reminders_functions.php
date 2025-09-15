<?php
function getUpcomingReminders($conn, $owner_id, $limit = 3) {
    $reminders = [];
    
    // Get upcoming appointments
    $query = "SELECT a.*, p.pet_name, p.animal_type, v.first_name, v.last_name 
              FROM appointments a 
              JOIN pets p ON a.pet_id = p.pet_id 
              JOIN veterinarians v ON a.vet_id = v.id 
              WHERE p.owner_id = ? 
              AND a.appointment_date >= CURDATE() 
              AND a.status != 'cancelled'
              ORDER BY a.appointment_date ASC, a.appointment_time ASC
              LIMIT ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $owner_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $reminder = [
            'type' => 'appointment',
            'title' => ucfirst($row['reason']) . ' with Dr. ' . $row['first_name'] . ' ' . $row['last_name'],
            'pet_name' => $row['pet_name'],
            'animal_type' => $row['animal_type'],
            'date' => $row['appointment_date'],
            'time' => $row['appointment_time'],
            'status' => $row['status']
        ];
        
        // Calculate days until appointment
        $today = new DateTime();
        $apptDate = new DateTime($row['appointment_date']);
        $interval = $today->diff($apptDate);
        $days = $interval->days;
        
        if ($days === 0) {
            $reminder['badge'] = ['text' => 'Today', 'class' => 'bg-primary'];
        } elseif ($days === 1) {
            $reminder['badge'] = ['text' => 'Tomorrow', 'class' => 'bg-warning'];
        } elseif ($days <= 7) {
            $reminder['badge'] = ['text' => 'In ' . $days . ' days', 'class' => 'bg-info'];
        } else {
            $reminder['badge'] = ['text' => date('M j', strtotime($row['appointment_date'])), 'class' => 'bg-secondary'];
        }
        
        $reminders[] = $reminder;
    }
    
    // Add vaccination reminders (example: next vaccination due)
    $query = "SELECT p.pet_name, p.animal_type, p.age, 
                     MAX(a.appointment_date) as last_vaccination
              FROM pets p
              LEFT JOIN appointments a ON p.pet_id = a.pet_id 
                  AND a.reason LIKE '%vaccin%' 
                  AND a.status = 'completed'
              WHERE p.owner_id = ?
              GROUP BY p.pet_id";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($pet = $result->fetch_assoc()) {
        $lastVaccination = $pet['last_vaccination'] ? new DateTime($pet['last_vaccination']) : null;
        $nextVaccination = $lastVaccination ? clone $lastVaccination : new DateTime();
        $nextVaccination->modify('+1 year'); // Annual vaccination reminder
        
        $today = new DateTime();
        if ($nextVaccination >= $today) {
            $interval = $today->diff($nextVaccination);
            $days = $interval->days;
            
            if ($days <= 30) { // Only show if vaccination is due in the next 30 days
                $reminder = [
                    'type' => 'vaccination',
                    'title' => 'Vaccination Due',
                    'pet_name' => $pet['pet_name'],
                    'animal_type' => $pet['animal_type'],
                    'date' => $nextVaccination->format('Y-m-d'),
                    'badge' => [
                        'text' => $days === 0 ? 'Today' : ($days === 1 ? 'Tomorrow' : 'In ' . $days . ' days'),
                        'class' => $days <= 7 ? 'bg-danger' : 'bg-warning'
                    ]
                ];
                
                $reminders[] = $reminder;
            }
        }
    }
    
    // Sort reminders by date
    usort($reminders, function($a, $b) {
        return strtotime($a['date']) - strtotime($b['date']);
    });
    
    // Return only the requested number of reminders
    return array_slice($reminders, 0, $limit);
}

// Function to render reminder badge
function renderReminderBadge($badge) {
    return '<span class="badge ' . htmlspecialchars($badge['class']) . '">' . 
           htmlspecialchars($badge['text']) . '</span>';
}

// Function to render a single reminder item
function renderReminderItem($reminder) {
    $html = '<div class="d-flex justify-content-between align-items-center mb-3">';
    $html .= '<div>';
    $html .= '<h6 class="mb-0">' . htmlspecialchars($reminder['title']) . '</h6>';
    $html .= '<small class="text-muted">For: ' . htmlspecialchars($reminder['pet_name']) . 
             ' (' . ucfirst($reminder['animal_type']) . ')</small>';
    $html .= '</div>';
    $html .= renderReminderBadge($reminder['badge']);
    $html .= '</div>';
    
    return $html;
}
?>
