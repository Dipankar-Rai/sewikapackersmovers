<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MX_Controller
{
    /**
     * Tables surfaced as counters on the dashboard, keyed by the name the
     * view binds to.
     */
    private $counters = array(
        'bookings'      => 'bookings',
        'contact'       => 'contacts',
        'newsletter'    => 'newsletter',
        'reviews'       => 'reviews',
        'blog'          => 'blog',
        'offers'        => 'offers',
        'gallery'       => 'gallery',
        'city'          => 'city',
        'ship_main'     => 'ship_main',
        'ship_tracking' => 'ship_tracking',
        'branches'      => 'branches',
        'logs'          => 'logs',
    );

    function index()
    {
    }

    function admin()
    {
        $this->load->view('view');
    }

    /**
     * Row counts for the stat cards, plus "new in the last 7 days" for the two
     * that people actually act on. count_all_results() is used instead of
     * get()->num_rows() so the rows are counted in the database rather than
     * pulled into PHP just to be measured.
     */
    function fetch_cards_data()
    {
        $data = array();

        foreach ($this->counters as $key => $table)
        {
            $data[$key] = $this->db->table_exists($table)
                ? (int) $this->db->count_all_results($table)
                : 0;
        }

        $data['bookings_week'] = $this->count_since('bookings', '-7 days');
        $data['contact_week']  = $this->count_since('contacts', '-7 days');

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    /**
     * The five most recent enquiries across bookings and contacts, newest
     * first, so the dashboard opens on something actionable.
     */
    function fetch_recent()
    {
        $recent = array();

        if ($this->db->table_exists('bookings'))
        {
            $rows = $this->db->select('name, phone, mfcity, mtcity, timestamp')
                             ->order_by('timestamp', 'DESC')
                             ->limit(5)
                             ->get('bookings')
                             ->result_array();

            foreach ($rows as $row)
            {
                $route = trim((string) $row['mfcity']);
                if ($row['mtcity'])
                {
                    $route = $route === '' ? $row['mtcity'] : $route . ' → ' . $row['mtcity'];
                }

                $recent[] = array(
                    'type'      => 'Booking',
                    'kind'      => 'booking',
                    'name'      => $row['name'],
                    'detail'    => $route,
                    'phone'     => $row['phone'],
                    'timestamp' => $row['timestamp'],
                );
            }
        }

        if ($this->db->table_exists('contacts'))
        {
            $rows = $this->db->select('name, phone, category, timestamp')
                             ->order_by('timestamp', 'DESC')
                             ->limit(5)
                             ->get('contacts')
                             ->result_array();

            foreach ($rows as $row)
            {
                $recent[] = array(
                    'type'      => 'Enquiry',
                    'kind'      => 'contact',
                    'name'      => $row['name'],
                    'detail'    => $row['category'],
                    'phone'     => $row['phone'],
                    'timestamp' => $row['timestamp'],
                );
            }
        }

        usort($recent, function ($a, $b) {
            return strcmp($b['timestamp'], $a['timestamp']);
        });

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array_slice($recent, 0, 6)));
    }

    private function count_since($table, $modifier)
    {
        if ( ! $this->db->table_exists($table))
        {
            return 0;
        }

        return (int) $this->db
            ->where('timestamp >=', date('Y-m-d H:i:s', strtotime($modifier)))
            ->count_all_results($table);
    }
}
