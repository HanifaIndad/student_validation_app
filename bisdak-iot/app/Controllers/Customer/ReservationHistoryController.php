<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ReservationModel;

class ReservationHistoryController extends BaseController
{
    /**
     * Display the customer's reservation history.
     */
    public function index()
    {
        // Must be logged in as a customer
        if (session()->get('role') !== 'customer') {
            session()->set('redirect_after_login', base_url('customer/reservations'));
            return redirect()->to(base_url('login'))->with('info', 'Please log in to view your reservations.');
        }

        $userId = session()->get('user_id');
        $model  = new ReservationModel();
        $model->autoCancelOverduePending();
        
        // Fetch all reservations for this specific user
        $reservations = $model->where('customer_id', $userId)
                              ->orderBy('created_at', 'DESC')
                              ->findAll();

        return view('customer/reservation_history', [
            'reservations' => $reservations
        ]);
    }

    /**
     * AJAX: View a single reservation's details (for a modal).
     */
    public function view(int $id)
    {
        if (session()->get('role') !== 'customer') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $model       = new ReservationModel();
        $model->autoCancelOverduePending();
        $reservation = $model->getWithItems($id);

        if (!$reservation || $reservation['customer_id'] !== session()->get('user_id')) {
            return $this->response->setJSON(['error' => 'Reservation not found or access denied.'])->setStatusCode(404);
        }

        return $this->response->setJSON($reservation);
    }

    /**
     * AJAX: Cancel a pending reservation.
     */
    public function cancel(int $id)
    {
        if (session()->get('role') !== 'customer') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $model       = new ReservationModel();
        $model->autoCancelOverduePending();
        $reservation = $model->find($id);

        if (!$reservation || $reservation['customer_id'] !== session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Reservation not found.']);
        }

        if ($reservation['status'] !== 'pending') {
            return $this->response->setJSON(['success' => false, 'message' => 'Only pending reservations can be cancelled.']);
        }

        if (strtolower((string) ($reservation['payment_option'] ?? '')) === 'full') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Full payment reservations cannot be cancelled online. Please contact the cashier.',
            ]);
        }

        $model->update($id, ['status' => 'cancelled']);
        $model->releaseReservedItems($id);

        return $this->response->setJSON(['success' => true]);
    }
}
