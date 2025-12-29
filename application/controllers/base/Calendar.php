<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Calendar extends Authenticated_Controller
{
    public function index($type, $objectClass, $guidObject)
    {
        $title = 'تقویم زمانبندی ';
        $now = new DateTime();
        $datetime = $now->format('Y-m-d');
        $month = '';
        $year = '';
        if($objectClass == 'Class_session_model'){
            $student_group = Student_group_model::FIND_ONE_BY_GUID($guidObject);
            $title .= 'کلاس '.$student_group->title;

            $service = ServiceModel::FIND_ONE_BY_GUID($student_group->guid_service);
            $service_category = ServiceCategoryModel::FIND_ONE_BY_GUID($service->guidServiceCategory);
            if ($service_category->isChecked('dependOnAcademicYear')){
                $education_year = Register_timing_model::GET_EDUCATION_YEAR($student_group->guid_sale_tahsili);
                $start_date = $education_year['start'];
                $end_date = $education_year['end'];
            }else if ($student_group->guid_register_timing){
                $register_timing = Register_timing_model::FIND_ONE_BY_GUID($student_group->guid_register_timing);
                $start_date = $register_timing->start_datetime;
                $end_date = $register_timing->end_datetime;
            }

            if($datetime < $start_date->format('Y-m-d')){
                $date = $start_date;
            }elseif ($datetime > $end_date->format('Y-m-d')){
                $date = $end_date;
            }else{
                $date = $now;
            }

        }elseif ($objectClass == 'Personel_model' || $objectClass == 'Student_model'){
            $date = $now;
        }

        $jalaliDate = gregorian_to_jalali($date->format('Y'),$date->format('m'),$date->format('d'),'-');
        $month = explode('-',$jalaliDate)[1];
        $year = explode('-',$jalaliDate)[0];

        $data = [
            'pageId' => generateRandomString(6),
            'pageTitle' => $title,
            'objectClass' => $objectClass,
            'guidObject' => $guidObject,
            'month' => $month,
            'year' => $year,
            'actionUrl' => site_url('base/calendar'),
            'localSites' => LocalSiteModel::FIND(),
        ];

        $main_content = $this->twig('base/calendar/index', $data, true);
        $main_content .= $this->twig('base/calendar/index.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search()
    {
        $data = [
            'month'=>input_post_int("month" , 0),
            'year'=>input_post_int("year", 10),
            'objectClass'=>input_post_string('objectClass'),
            'guidObject'=>input_post_string('guidObject'),
        ];

        $calendars = [];

        if ($data['objectClass'] == 'Class_session_model'){
            $calendars = $this->get_student_group_calendar_items($data['guidObject'], $data['year'], $data['month']);
        }elseif ($data['objectClass'] == 'Personel_model'){
            $calendars = $this->get_personnel_calendar_items($data['guidObject'], $data['year'], $data['month']);
        }elseif ($data['objectClass'] == 'Student_model'){
            $calendars = $this->get_student_calendar_items($data['guidObject'], $data['year'], $data['month']);
        }

        $firstDayIndex = NumbersToEn(jdate('w',jmktime(0,0,0,$data['month'],1,$data['year'])));
        $monthDaysCount = NumbersToEn(jdate('t',jmktime(0,0,0,$data['month'],1,$data['year'])));

        $rows = ceil(((int)$monthDaysCount + (int)$firstDayIndex) / 7);

        $holidays = [];
        $s = new DateTime(jalali_to_gregorian($data['year'],$data['month'],01,'-'));
        $e = new DateTime(jalali_to_gregorian($data['year'],$data['month'],31,'-'));
        $_holidays = $this->db->select()->from(Holiday_model::DB_TABLE)
            ->where('SUBSTR(`date`,1,10) >= ',$s->format('Y-m-d'))
            ->where('SUBSTR(`date`,1,10) <= ',$e->format('Y-m-d'))
            ->get()->result();
        if ($_holidays){
            foreach ($_holidays as $_holiday){
                $holidays[] = strtotime($_holiday->date);
            }
        }


        $firstDayIndex++;
        $html = '';
        $firstDay = $firstDayIndex;
        $day = 1;
        for ($i=1;$i<=$rows;$i++){
            $html .= '<tr>';
            for ($j=1;$j<=7;$j++){
                if ($j >= $firstDay && $day <= $monthDaysCount){
                    $events = '';
                    $c = [];
                    if ($calendars){
                        foreach ($calendars as $calendar){
                            $calendarDate = NumbersToEn(jdate('Y-n-j',$calendar->startDatetime->getTimestamp()));
                            $startHour = date('H:i',$calendar->startDatetime->getTimestamp());
                            $endHour = date('H:i',$calendar->endDatetime->getTimestamp());
                            $hour = $startHour.' الی '.$endHour;
                            if($calendarDate == $data['year'].'-'.$data['month'].'-'.$day){
                                $c[] = $calendar;
                                $events .= '<div class="d-flex" style="background: #8a8989;border-radius: 8px;color: #fff;padding: 4px;text-align: center;margin-bottom: 5px;gap:5px"><div class="dropdown">
  <button class=" " style="background: transparent;border: none" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <i class="fa fa-sort-desc" aria-hidden="true"></i>
  </button>
  <div class="dropdown-menu" style="right: 0" aria-labelledby="dropdownMenuButton">
    <a onclick="removeCalendar('.$calendar->id.')" class="dropdown-item text-right" href="#">حذف</a>
  </div>
</div>'.$hour.'<div>'.$calendar->title.'</div></div>';
                            }
                        }
                    }

                    $m = $data['month'];
                    if(strlen($data['month']) == 1){
                        $m = '0'.$m;
                    }
                    $d = $data['year'].'-'.$m.'-'.$day;

                    $weekday = NumbersToEn(jdate('N',jmktime(0,0,0,$m,$day,$data['year'])));
                    $bg_red = '';
                    if ($weekday == 6 || ($holidays && in_array(jmktime(0,0,0,$m,$day,$data['year']),$holidays))){
                        $bg_red = 'background-color:#d7050547;';
                    }
                    $hasConflict = '';
                    if($c){
                        $hasConflict = $this->hasDatetimeConflict($c) ? 'border:solid 2px red;' : '';
                    }

                    $dayHtml = '<div class="" style="position: absolute;
top: 5px;
right: 5px;">'.$day.'</div>';
                    $html .= '<td style="width: 70px;position:relative;white-space:normal !important;min-height:80px;padding-top: 27px;'.$hasConflict.$bg_red.'">'.$dayHtml.$events;
                    $html .= '<i onclick="addCalendar(\''.$d.'\')" style="position: absolute;bottom: 4px;left: 4px;color: green;cursor: pointer" class="fa fa-plus" aria-hidden="true"></i></td>';
                    $day++;
                }else{
                    $html .= '<td style="min-height:80px;padding-top: 27px;">-</td>';
                }
            }
            $firstDay = 1;
            $html .= '</tr>';
        }

        $data['data'] = $html;

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $object_class = input_post_string("object_class","");
        $object_id = input_post_int("object_id" , -1);
        $id = input_post_int("id" , -1);
        $is_private = 1;

        if(!$this->has_permission($object_class)){
            return;
        }

        $note = new Note_model($id);

        if($note->PK() < 1){
            $note->id_user = $this->current_user->PK();
            $note->object_class = $object_class;
            $note->object_id = $object_id;
        } else {
            if( ($note->id_user !== $this->current_user->PK()) ||
                ($note->object_class !== $object_class) ||
                ($note->object_id !== $object_id) ){
                throw new Exception("Error Processing Request #1928", 1);
            }
        }
        $note->body = input_post_string("body", "");
        $note->is_private = (int)$is_private;

        $v = $note->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $note->save();

        echo json_encode([
            "code"=>1 , "message"=>"یادداشت با موفقیت ذخیره شد.",
            "note" => $note
        ]);
    }

    // ------------------------------------------------------------------------

    public function delete()
    {
        $id = input_post_int("id" , -1);
        $calendar = new CalendarModel($id);
        $calendar->delete();
        echo json_encode([
            "code"=>1 ,
            "message"=>"تقویم زمانی با موفقیت حذف شد.",
        ]);
    }

    // ------------------------------------------------------------------------

    private function hasDatetimeConflict($calendars)
    {
        foreach ($calendars as $calendar){
            foreach ($calendars as $c){
                if($calendar->id != $c->id){
                    if(
                        ($calendar->startDatetime->getTimestamp() < $c->endDatetime->getTimestamp()) &&
                        ($calendar->endDatetime->getTimestamp() > $c->startDatetime->getTimestamp())
                    ){
                        return true;
                    }else{
                        return false;
                    }
                }
            }
        }
        return false;
    }

    // ------------------------------------------------------------------------

    public function saveCalendarItem()
    {
        $calendarItem = $this->input->post('calendarItem');
        $startMinute = $calendarItem['startMinute'] != '0' ?: '00';
        $endMinute = $calendarItem['endMinute'] != '0' ?: '00';

        $dateJalali = explode('-',$calendarItem['date']);
        $date = date('Y-m-d',jmktime(0,0,0,$dateJalali[1],$dateJalali[2],$dateJalali[0]));
        $calendar = new CalendarModel();
        $start = $date.' '.$calendarItem['startHour'].':'.$startMinute.":00";
        $calendar->startDatetime = new DateTime($start);
        $end = $date.' '.$calendarItem['endHour'].':'.$endMinute.":00";
        $calendar->endDatetime = new DateTime($end);
        $calendar->guidLocalSite = $calendarItem['guidLocalSite'];
        $calendar->objectClass = $calendarItem['objectClass'];
        $calendar->guidObject = $calendarItem['guidObject'];
        $calendar->save();

        echo json_encode([
            'code' => 1,
            'message' => 'رکورد تقویم زمانی با موفقیت ذخیره شد.'
        ]);
    }

    // ------------------------------------------------------------------------

    private function get_student_calendar_items($guid_object, $year, $month)
    {
        $calendars = [];
        $student = new Student_model($guid_object);
        $STUDENT_STUDENT_GROUP = Student_student_group_model::DB_TABLE;
        $STUDENT_GROUP = Student_group_model::DB_TABLE;
        $CLASS_SESSION = Class_session_model::DB_TABLE;
        $REGISTER_TIMING = Register_timing_model::DB_TABLE;
        $CALENDAR = CalendarModel::DB_TABLE;
        $student_student_groups = $this->db->select("$STUDENT_STUDENT_GROUP.*,$CLASS_SESSION.guid as guid_class_session")->from($STUDENT_STUDENT_GROUP)
            ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $STUDENT_STUDENT_GROUP.guid_student_group")
            ->join($CLASS_SESSION,"$CLASS_SESSION.guid_student_group = $STUDENT_GROUP.guid")
            ->where("$STUDENT_STUDENT_GROUP.guid_student",$student->guid)
            ->get()->result();
        if ($student_student_groups){
            foreach ($student_student_groups as $student_student_group){
                $periods = [];
                $guid_class_session = $student_student_group->guid_class_session;
                if ($student_student_group->end_date == '1800-01-01 00:00:00'){
                    $register_timing = $this->db->select("$REGISTER_TIMING.end_datetime")->from($CLASS_SESSION)
                        ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $CLASS_SESSION.guid_student_group")
                        ->join($REGISTER_TIMING,"$REGISTER_TIMING.guid = $STUDENT_GROUP.guid_register_timing")
                        ->where("$CLASS_SESSION.guid", $guid_class_session)
                        ->get()->row();
                    if($register_timing){
                        $end = new DateTime($register_timing->end_datetime);
                        $periods[] = [
                            'start' => $student_student_group->date,
                            'end' => $end->format('Y-m-d H:i:s')
                        ];
                    }
                }else{
                    $periods[] = [
                        'start' => $student_student_group->date,
                        'end' => $student_student_group->end_date
                    ];
                }
                foreach ($periods as $period){
                    $start = false;
                    $end = false;
                    $S1_DATE = jalali_to_gregorian($year,$month,01,'-').' 00:00:00';
                    $E1_DATE = jalali_to_gregorian($year,$month,31,'-').' 23:59:00';
                    $S2_DATE = $period['start'];
                    $E2_DATE = $period['end'];

                    $S1 = new DateTime($S1_DATE);
                    $S2 = new DateTime($S2_DATE);
                    $E1 = new DateTime($E1_DATE);
                    $E2 = new DateTime($E2_DATE);

                    if($S2 >= $S1 && $E1 >= $E2){
                        $start = $S2;
                        $end = $E2;
                    }elseif ($S2 < $S1 && $E2 >= $S1){
                        $start = $S1;
                        $end = $E2;
                    }elseif ($E2 > $E1 && $E1 >= $S2){
                        $start = $S2;
                        $end = $E1;
                    }elseif ($S1 >= $S2 && $E2 >= $E1){
                        $start = $S1;
                        $end = $E1;
                    }
                    if($start && $end){
                        $calendar_records = $this->db->select("$CALENDAR.*,$STUDENT_GROUP.title")->from($CALENDAR)
                            ->join($CLASS_SESSION,"$CLASS_SESSION.guid = $CALENDAR.guidObject")
                            ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $CLASS_SESSION.guid_student_group")
                            ->where('startDatetime >=',$start->format('Y-m-d H:i:s'))
                            ->where('endDatetime <=',$end->format('Y-m-d H:i:s'))
                            ->where('objectClass','Class_session_model')
                            ->where('guidObject',$student_student_group->guid_class_session)
                            ->get()->result();
                        if ($calendar_records){
                            foreach ($calendar_records as $calendar_record){
                                $calendars[] = $calendar_record;
                            }
                        }
                    }
                }
            }
        }
        if ($calendars){
            foreach ($calendars as $calendar){
                $calendar->startDatetime = new DateTime($calendar->startDatetime);
                $calendar->endDatetime = new DateTime($calendar->endDatetime);
            }
        }
        return $calendars;
    }

    // ------------------------------------------------------------------------

    private function get_personnel_calendar_items($guid_object, $year, $month)
    {
        $calendars = [];
        $personnel = new Personel_model($guid_object);
        $SESSION_PERSONNEL = Session_personnel_model::DB_TABLE;
        $CLASS_SESSION = Class_session_model::DB_TABLE;
        $STUDENT_GROUP = Student_group_model::DB_TABLE;
        $REGISTER_TIMING = Register_timing_model::DB_TABLE;
        $CALENDAR = CalendarModel::DB_TABLE;
        $session_personnels = $this->db->select("$SESSION_PERSONNEL.*")->from($SESSION_PERSONNEL)
            ->join($CLASS_SESSION,"$CLASS_SESSION.guid = $SESSION_PERSONNEL.guid_class_session")
            ->where("$SESSION_PERSONNEL.guid_personnel",$personnel->guid)
            ->get()->result();
        if ($session_personnels){
            foreach ($session_personnels as $session_personnel){
                $periods = [];
                $guid_class_session = $session_personnel->guid_class_session;
                if ($session_personnel->end_date == '1800-01-01 00:00:00'){
                    $register_timing = $this->db->select("$REGISTER_TIMING.end_datetime")->from($CLASS_SESSION)
                        ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $CLASS_SESSION.guid_student_group")
                        ->join($REGISTER_TIMING,"$REGISTER_TIMING.guid = $STUDENT_GROUP.guid_register_timing")
                        ->where("$CLASS_SESSION.guid", $guid_class_session)
                        ->get()->row();
                    if($register_timing){
                        $end = new DateTime($register_timing->end_datetime);
                        $periods[] = [
                            'start' => $session_personnel->date,
                            'end' => $end->format('Y-m-d H:i:s')
                        ];
                    }
                }else{
                    $periods[] = [
                        'start' => $session_personnel->date,
                        'end' => $session_personnel->end_date
                    ];
                }
                foreach ($periods as $period){
                    $start = false;
                    $end = false;
                    $S1_DATE = jalali_to_gregorian($year,$month,01,'-').' 00:00:00';
                    $E1_DATE = jalali_to_gregorian($year,$month,31,'-').' 23:59:00';
                    $S2_DATE = $period['start'];
                    $E2_DATE = $period['end'];

                    $S1 = new DateTime($S1_DATE);
                    $S2 = new DateTime($S2_DATE);
                    $E1 = new DateTime($E1_DATE);
                    $E2 = new DateTime($E2_DATE);

                    if($S2 >= $S1 && $E1 >= $E2){
                        $start = $S2;
                        $end = $E2;
                    }elseif ($S2 < $S1 && $E2 >= $S1){
                        $start = $S1;
                        $end = $E2;
                    }elseif ($E2 > $E1 && $E1 >= $S2){
                        $start = $S2;
                        $end = $E1;
                    }elseif ($S1 >= $S2 && $E2 >= $E1){
                        $start = $S1;
                        $end = $E1;
                    }
                    if($start && $end){
                        $calendar_records = $this->db->select("$CALENDAR.*,$STUDENT_GROUP.title")->from($CALENDAR)
                            ->join($CLASS_SESSION,"$CLASS_SESSION.guid = $CALENDAR.guidObject")
                            ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $CLASS_SESSION.guid_student_group")
                            ->where('startDatetime >=',$start->format('Y-m-d H:i:s'))
                            ->where('endDatetime <=',$end->format('Y-m-d H:i:s'))
                            ->where('objectClass','Class_session_model')
                            ->where('guidObject',$session_personnel->guid_class_session)
                            ->get()->result();
                        if ($calendar_records){
                            foreach ($calendar_records as $calendar_record){
                                $calendars[] = $calendar_record;
                            }
                        }
                    }
                }
            }
        }
        if ($calendars){
            foreach ($calendars as $calendar){
                $calendar->startDatetime = new DateTime($calendar->startDatetime);
                $calendar->endDatetime = new DateTime($calendar->endDatetime);
            }
        }
        return $calendars;
    }

    // ------------------------------------------------------------------------

    private function get_student_group_calendar_items($guid_object, $year, $month)
    {
        $calendars = [];
        $guidObjects = [];
        $CLASS_SESSION = Class_session_model::DB_TABLE;
        $STUDENT_GROUP = Student_group_model::DB_TABLE;

        $sessions = Class_session_model::FIND([
            'guid_student_group' => $guid_object
        ]);
        if ($sessions){
            foreach ($sessions as $session){
                $guidObjects[]  = $session->guid;
            }
        }
        $S1_DATE = jalali_to_gregorian($year,$month,01,'-').' 00:00:00';
        $E1_DATE = jalali_to_gregorian($year,$month,31,'-').' 23:59:00';
        $S1 = new DateTime($S1_DATE);
        $E1 = new DateTime($E1_DATE);

        if ($guidObjects){
            $calendar_records = CalendarModel::FIND([
                'page_size' => 1000,
                'objectClass' => 'Class_session_model',
                'guidObject' => $guidObjects,
                'startDatetime' => $S1->format('Y-m-d H:i:s'),
                'endDatetime' => $E1->format('Y-m-d H:i:s'),
            ]);
            if ($calendar_records){
                foreach ($calendar_records as $calendar_record){
                    $student_group = $this->db->select("$STUDENT_GROUP.title")->from($CLASS_SESSION)
                        ->join($STUDENT_GROUP,"$STUDENT_GROUP.guid = $CLASS_SESSION.guid_student_group")
                        ->where("$CLASS_SESSION.guid",$calendar_record->guidObject)
                        ->get()->row();
                    if($student_group){
                        $calendar_record->title = $student_group->title;
                    }
                    $calendars[] = $calendar_record;
                }
            }
        }
        return $calendars;
    }
}
