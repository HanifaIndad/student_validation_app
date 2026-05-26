<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\ReservationItemModel;

class ReservationController extends BaseController
{
    /**
     * Display all reservations for the cashier.
     */
    public function index()
    {
        $model = new ReservationModel();
        $model->autoCancelOverduePending();
        $status = $this->request->getGet('status');

        $validStatuses = ['pending', 'ready_to_pickup', 'completed', 'cancelled', 'expired'];
        if ($status && !in_array($status, $validStatuses)) {
            $status = null;
        }

        $reservations = $model->getReservations($status);

        return view('cashier/reservations', [
            'activeMenu' => 'reservations',
            'reservations' => $reservations,
            'filter' => $status,
        ]);
    }

    /**
     * View a single reservation with items.
     */
    public function view(int $id)
    {
        $model = new ReservationModel();
        $model->autoCancelOverduePending();
        $reservation = $model->getWithItems($id);

        if (!$reservation) {
            return redirect()->to(base_url('cashier/reservations'))->with('error', 'Reservation not found.');
        }

        return $this->response->setJSON($reservation);
    }

    /**
     * Update reservation status (confirm, complete, cancel).
     */
    public function updateStatus(int $id)
    {
        $model = new ReservationModel();
        $model->autoCancelOverduePending();
        $status = $this->request->getPost('status');
        if (!$status) {
            try {
                $json = $this->request->getJSON(true);
                $status = $json['status'] ?? null;
            } catch (\Throwable $e) {
                // not JSON
            }
        }

        $allowed = ['ready_to_pickup', 'completed', 'cancelled'];
        if (!in_array($status, $allowed)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid status.']);
        }

        $reservation = $model->find($id);
        if (!$reservation) {
            return $this->response->setJSON(['success' => false, 'message' => 'Reservation not found.']);
        }

        $updateData = ['status' => $status];
        if (in_array($status, ['completed', 'ready_to_pickup'])) {
            $updateData['processed_by'] = session()->get('user_id');
            $updateData['processed_at'] = date('Y-m-d H:i:s');
        }

        $model->update($id, $updateData);

        if ($status === 'cancelled') {
            $model->releaseReservedItems($id);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Reservation ' . $status . ' successfully.',
        ]);
    }

    /**
     * AJAX: Find a reservation by reference number (for POS cart loading).
     */
    public function findByRef(string $ref)
    {
        if (!in_array(session()->get('role'), ['cashier', 'admin'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $ref = strtoupper(trim($ref));
        $reservationModel = new ReservationModel();
        $reservationModel->autoCancelOverduePending();
        $reservation = $reservationModel->where('reservation_ref', $ref)->first();

        if (!$reservation) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Reservation not found.']);
        }

        $loadable = ['ready_to_pickup'];
        if (!in_array($reservation['status'], $loadable)) {
            $msg = match ($reservation['status']) {
                'pending'   => 'This reservation is still pending and not ready for pickup yet.',
                'confirmed' => 'This reservation is not ready for pickup yet.',
                'completed' => 'This reservation has already been completed.',
                'cancelled' => 'This reservation has been cancelled.',
                'expired'   => 'This reservation has expired.',
                default     => 'This reservation cannot be loaded.',
            };
            return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
        }

        $itemModel = new ReservationItemModel();
        $items = $itemModel->where('reservation_id', $reservation['reservation_id'])->findAll();

        return $this->response->setJSON([
            'status'      => 'success',
            'reservation' => array_merge($reservation, ['items' => $items]),
        ]);
    }
}
