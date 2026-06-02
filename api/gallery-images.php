<?php
/**
 * GET /api/gallery-images - Gallery image list
 */
header('Content-Type: application/json');
echo json_encode([
    'gym-img1.jpeg', 'gym-img2.jpeg', 'gym-img3.jpeg',
    'gym-img4.jpeg', 'gym-img5.jpeg', 'gym-img6.jpeg',
    'gym-img7.jpeg', 'gym-img8.jpeg', 'gym-img9.jpeg'
]);
