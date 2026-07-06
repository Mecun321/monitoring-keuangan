<div class="card panel-card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1">
                    {{ $title }}
                </h3>

                <p class="text-muted mb-0">
                    {{ $subtitle }}
                </p>
            </div>

            <div>
                {{ $slot }}
            </div>
        </div>
    </div>
</div>