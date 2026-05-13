<?php
class Common_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function save_data($table,$value)
    {
        return $this->db->insert($table,$value);
    }

    function chageStatus($value)
    {
        $this->db->where('id', $value['id'])->update($value['table'], array('status' => $value['status']));
    }

    public function get_reg_id($value) {
        return $this->db->select('id')->where(array('mail' => $value['mail'], 'dob' => $value['dob']))->get('registration')->row_array();
    }

    public function check_mail($val)
    {
        $query = $this->db->select('*')->where('mail', $val['mail'])->get($val['table'])->row_array();
        if ($query) {
            return true;
        } else {
            return false;
        }
    }

    public function check_number($val)
    {
        $query = $this->db->select('*')->where('mobile', $val['mobile'])->get($val['table'])->row_array();
        if ($query) {
            return true;
        } else {
            return false;
        }
    }
    
    function getIndianCurrency(float $number)
    {
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            0 => '', 1 => 'One', 2 => 'Two',
            3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
            7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
            13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
            40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
            70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'lakh', 'Crore');
        while ($i < $digits_length) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += $divider == 10 ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
            } else $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
    }

    public function count_all($table, $where = "1=1")
    {
        $this->db->from($table);
        $this->db->where($where);

        return $this->db->count_all_results();
    }

    public function sum_all($column, $table, $where = "1=1")
    {
        $this->db->select_sum($column);
        $this->db->where($where);
        $result = $this->db->get($table)->row();
        return $result->$column;
    }

    public function get_all($table) {
        return $this->db->select('*')->get($table)->result_array();
    }

    public function get_all_sector() {
        return $this->db->select('*')->where(array('status' => 1,'id !=' => 18))->get('sector')->result_array();
    }

    public function get_all_sec() {
        return $this->db->select('*')->where(array('status' => 1, 'id' => 18))->get('sector')->result_array();
    }

    public function get_data($table,$con) {
        return $this->db->select('*')->where($con)->get($table)->row_array();
    }

    public function get_data_with_condition($table, $con) {
        return $this->db->select('*')->where($con)->get($table)->result_array();
    }
}
?>