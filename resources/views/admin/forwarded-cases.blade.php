<x-admin-layout>
<!-- Include Bootstrap Icons if not yet in your layout -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="card-title mb-0 fw-bold" style="font-family: 'Nunito', sans-serif;">Forwarded Case Meetings</h2>
        </div>
        <div class="card-body">
            @if($forwardedSanctions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped" style="font-family: 'Nunito', sans-serif;">
                    <thead class="table-dark">
                        <tr>
                            <th>Student Involved</th>
                            <th>Offense</th>
                            <th>Sanction</th>
                            <th>Urgency</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($forwardedSanctions as $sanction)
                        <tr>
                            <td>{{ $sanction->caseMeeting->student ? $sanction->caseMeeting->student->full_name : 'Unknown' }}</td>
                            <td>{{ $sanction->violation ? $sanction->violation->title : 'N/A' }}</td>
                            <td>{{ $sanction->sanction }}</td>
                            <td>{{ ucfirst($sanction->caseMeeting->urgency_level ?? 'N/A') }}</td>
                            <td class="text-center">
                                 <!-- View Summary -->
        <button class="btn btn-outline-info view-summary-btn"
                data-student="{{ $sanction->caseMeeting->student->full_name ?? 'N/A' }}"
                data-meeting-type="{{ ucfirst(str_replace('_', ' ', $sanction->caseMeeting->meeting_type)) }}"
                data-date="{{ $sanction->caseMeeting->scheduled_date?->format('Y-m-d') ?? 'N/A' }}"
                data-time="{{ $sanction->caseMeeting->scheduled_time?->format('H:i') ?? 'N/A' }}"
                data-location="{{ $sanction->caseMeeting->location ?? 'N/A' }}"
                data-urgency="{{ ucfirst($sanction->caseMeeting->urgency_level ?? 'N/A') }}"
                data-reason="{{ $sanction->caseMeeting->reason ?? 'N/A' }}"
                data-summary="{{ $sanction->caseMeeting->summary ?? 'N/A' }}"
                data-recommendations="{{ $sanction->caseMeeting->recommendations ?? 'N/A' }}"
                title="View Summary Report">
            <i class="ri-eye-line"></i>
        </button>

        <!-- Approve -->
        <button class="btn btn-outline-success approve-sanction-btn"
                data-sanction-id="{{ $sanction->id }}"
                title="Approve Sanction">
            <i class="ri-check-line"></i>
        </button>

        <!-- Reject -->
        <button class="btn btn-outline-danger reject-sanction-btn"
                data-sanction-id="{{ $sanction->id }}"
                title="Reject Sanction">
            <i class="ri-close-line"></i>
        </button>

        <!-- Edit -->
        <button class="btn btn-outline-warning edit-sanction-btn"
                data-sanction-id="{{ $sanction->id }}"
                data-sanction-text="{{ $sanction->sanction }}"
                data-notes="{{ $sanction->notes }}"
                title="Edit Sanction">
            <i class="ri-edit-line"></i>
        </button>
    </div>
</td>                  </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $forwardedSanctions->links() }}
            </div>

            @else
            <div class="alert alert-info" style="font-family: 'Nunito', sans-serif;">
                <i class="ri-information-line me-2"></i>
                No forwarded case meetings found.
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Summary Modal -->
<div class="modal fade" id="summaryModal" tabindex="-1" aria-labelledby="summaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="summaryModalLabel">Case Meeting Summary</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Student:</strong> <span id="summary-student"></span></p>
                <p><strong>Meeting Type:</strong> <span id="summary-meeting-type"></span></p>
                <p><strong>Scheduled Date:</strong> <span id="summary-date"></span></p>
                <p><strong>Scheduled Time:</strong> <span id="summary-time"></span></p>
                <p><strong>Location:</strong> <span id="summary-location"></span></p>
                <p><strong>Urgency:</strong> <span id="summary-urgency"></span></p>
                <p><strong>Reason:</strong> <span id="summary-reason"></span></p>
                <p><strong>Summary:</strong> <span id="summary-summary"></span></p>
                <p><strong>Recommendations:</strong> <span id="summary-recommendations"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Sanction Modal -->
<div class="modal fade" id="editSanctionModal" tabindex="-1" aria-labelledby="editSanctionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSanctionModalLabel">Edit Sanction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSanctionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modal-sanction" class="form-label">Sanction</label>
                        <textarea class="form-control" id="modal-sanction" name="sanction" rows="3" required></textarea>
                        <div class="invalid-feedback" id="sanction-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="modal-notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="modal-notes" name="notes" rows="2"></textarea>
                        <div class="invalid-feedback" id="notes-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Sanction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Approve sanction
    const approveButtons = document.querySelectorAll('.approve-sanction-btn');
    approveButtons.forEach(button => {
        button.addEventListener('click', function () {
            const sanctionId = this.getAttribute('data-sanction-id');
            if (confirm('Are you sure you want to approve this sanction? This will mark the case meeting as completed.')) {
                fetch(`/admin/sanctions/${sanctionId}/approve`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) location.reload();
                })
                .catch(error => {
                    alert('An error occurred while approving the sanction.');
                    console.error(error);
                });
            }
        });
    });

    // Reject sanction
    const rejectButtons = document.querySelectorAll('.reject-sanction-btn');
    rejectButtons.forEach(button => {
        button.addEventListener('click', function () {
            const sanctionId = this.getAttribute('data-sanction-id');
            if (confirm('Are you sure you want to reject this sanction?')) {
                fetch(`/admin/sanctions/${sanctionId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) location.reload();
                })
                .catch(error => {
                    alert('An error occurred while rejecting the sanction.');
                    console.error(error);
                });
            }
        });
    });

    // View summary modal
    const summaryButtons = document.querySelectorAll('.view-summary-btn');
    summaryButtons.forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('summary-student').textContent = this.getAttribute('data-student');
            document.getElementById('summary-meeting-type').textContent = this.getAttribute('data-meeting-type');
            document.getElementById('summary-date').textContent = this.getAttribute('data-date');
            document.getElementById('summary-time').textContent = this.getAttribute('data-time');
            document.getElementById('summary-location').textContent = this.getAttribute('data-location');
            document.getElementById('summary-urgency').textContent = this.getAttribute('data-urgency');
            document.getElementById('summary-reason').textContent = this.getAttribute('data-reason');
            document.getElementById('summary-summary').textContent = this.getAttribute('data-summary');
            document.getElementById('summary-recommendations').textContent = this.getAttribute('data-recommendations');

            const modal = new bootstrap.Modal(document.getElementById('summaryModal'));
            modal.show();
        });
    });

    // Edit sanction modal
    const editButtons = document.querySelectorAll('.edit-sanction-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const sanctionId = this.getAttribute('data-sanction-id');
            const sanctionText = this.getAttribute('data-sanction-text');
            const notes = this.getAttribute('data-notes');
            document.getElementById('modal-sanction').value = sanctionText;
            document.getElementById('modal-notes').value = notes;
            document.getElementById('editSanctionForm').action = `/admin/sanctions/${sanctionId}`;
            const modal = new bootstrap.Modal(document.getElementById('editSanctionModal'));
            modal.show();
        });
    });
});
</script>
</x-admin-layout>
