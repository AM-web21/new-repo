<?php
$searchText = $_GET['search'] ?? '';
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="text-center p-5 shadow-sm rounded-4 bg-white" style="max-width: 420px;">

        <div class="mb-3">
            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center"
                 style="width:80px;height:80px;">
                <i class="bi bi-search fs-1 text-muted"></i>
            </div>
        </div>

        <h4 class="fw-bold mb-2">No users found</h4>

        <p class="text-muted mb-4">
            We couldn’t find any users matching
            <strong>"<?= $searchText ?>"</strong>
        </p>

        <ul class="list-unstyled text-muted small mb-4">
            <li>• Check spelling</li>
            <li>• Try full name or email</li>
            <li>• Use fewer keywords</li>
        </ul>
    </div>
</div>
