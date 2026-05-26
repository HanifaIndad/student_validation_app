<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;

class SensorController extends BaseController
{
    public function manageSensors()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/login');
        }

        return view('cashier/sensors', [
            'activeMenu' => 'sensors',
        ]);
    }

    /**
     * Live sensor data endpoint polled by the sensors page.
     * Uses sensor_readings when available, otherwise maps shelf_readings.
     */
    public function liveData()
    {
        if (session()->get('role') !== 'cashier') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $db = \Config\Database::connect();

        if ($db->tableExists('sensor_readings')) {
            $rows = $db->query("
                SELECT sr.sensor_id,
                       sr.label,
                       sr.weight,
                       sr.max_weight,
                       sr.online,
                       sr.product_name AS product,
                       sr.recorded_at
                FROM sensor_readings sr
                INNER JOIN (
                    SELECT sensor_id, MAX(recorded_at) AS latest
                    FROM sensor_readings
                    GROUP BY sensor_id
                ) latest ON sr.sensor_id = latest.sensor_id AND sr.recorded_at = latest.latest
                ORDER BY sr.sensor_id ASC
            ")->getResultArray();

            if (!empty($rows)) {
                foreach ($rows as &$r) {
                    $isFresh = false;
                    if (!empty($r['recorded_at'])) {
                        $diff = time() - strtotime($r['recorded_at']);
                        $isFresh = $diff <= 15;
                        $r['last_seen'] = $diff < 60 ? 'just now'
                            : ($diff < 3600 ? floor($diff / 60) . 'm ago'
                            : floor($diff / 3600) . 'h ago');
                    } else {
                        $r['last_seen'] = '-';
                    }
                    // Treat stale readings as offline even if latest row still has online=1.
                    $r['online'] = ((bool) $r['online']) && $isFresh;
                }
                unset($r);

                return $this->response->setJSON(['sensors' => $rows]);
            }
        }

        if ($db->tableExists('shelf_readings')) {
            $latest = $db->table('shelf_readings')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!$latest) {
                return $this->response->setJSON(['sensors' => []]);
            }

            $recordedAt = $latest['created_at'] ?? null;
            $lastSeen = '-';
            $isFresh = false;

            if (!empty($recordedAt)) {
                $diff = time() - strtotime($recordedAt);
                $isFresh = $diff <= 15;
                $lastSeen = $diff < 60 ? 'just now'
                    : ($diff < 3600 ? floor($diff / 60) . 'm ago'
                    : floor($diff / 3600) . 'h ago');
            }

            $defaultMaxWeight = 300.0;
            $rows = [
                [
                    'id' => 1,
                    'sensor_id' => 1,
                    'label' => 'Shelf 1',
                    'weight' => (float) ($latest['shelf1_weight'] ?? 0),
                    'stocks' => (float) ($latest['shelf1_stocks'] ?? 0),
                    'max_weight' => $defaultMaxWeight,
                    'online' => $isFresh,
                    'product' => 'Load Cell Shelf 1',
                    'recorded_at' => $recordedAt,
                    'last_seen' => $lastSeen,
                ],
                [
                    'id' => 2,
                    'sensor_id' => 2,
                    'label' => 'Shelf 2',
                    'weight' => (float) ($latest['shelf2_weight'] ?? 0),
                    'stocks' => (float) ($latest['shelf2_stocks'] ?? 0),
                    'max_weight' => $defaultMaxWeight,
                    'online' => $isFresh,
                    'product' => 'Load Cell Shelf 2',
                    'recorded_at' => $recordedAt,
                    'last_seen' => $lastSeen,
                ],
            ];

            return $this->response->setJSON(['sensors' => $rows]);
        }

        return $this->response->setJSON(['sensors' => []]);
    }
}
