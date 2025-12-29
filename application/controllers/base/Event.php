<?php defined('BASEPATH') or exit('No direct script access allowed');


class Event extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // ------------------------------------------------------------------------

    public function index()
    {
        Menu_hit_model::HIT('ecHabSIR');

        if (!Permission_model::USER_HAS_PERMISSION("event")) {
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'لیست رخداد ها',
        ];

        // ------------------------------------------------
        $schools = [];
        $schools['default'] = [
            'label'=>"انتخاب",
            'value'=>''
        ];
        $idb = null;
        $_schools = Branch_model::FIND([
            'page_size'=>100,

            'idb' => $idb,
        ]);
        if(count($_schools) > 0){
            foreach($_schools as $branch){
                $b = Chart_tree_model::FIND([
                    'page_size'=>1,
                    'xtype'=>Chart_tree_model::XTYPE_BRANCH,
                    'idx'=>$branch->idb
                ]);
                if($b){
                    $schools['branch-' . $branch->idb] = [
                        'label'=>$branch->title_fa,
                        'value'=>$b->idt
                    ];
                }
            }
        }
        // ------------------------------------------------
        $types = [];
        $types['default'] = [
            'label'=>"انتخاب",
            'value'=>''
        ];
        $_types = Event_model::GET_TYPE();
        if (count($_types) > 0){
            foreach ($_types as $key => $type) {
                $types['event-' . $key] = [
                    'label' => $type,
                    'value' => $key
                ];
            }
        }
        // ------------------------------------------------

        $js_data = [
            'pageId' => $data["page_id"],
            'viewUrl' => site_url('base/event/view/'),
            'editUrl' => site_url('base/event/edit/'),
            'searchUrl' => site_url('base/event/search/'),
            'types' => $types,
            'schools' => $schools,
        ];

        $main_content = $this->twig("base/event/index", $data, true);
        $main_content .= $this->twig("base/event/index.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search()
    {
        if(!Permission_model::USER_HAS_PERMISSION("event")){
            echo json_encode([
                'code'=>-1,
                'message'=>'دسترسی لازم برای مشاهده این صفحه را ندارید.'
            ]);
            return;
        }

        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));

        $data['data'] = Event_model::FIND($data, $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $event){
            $event->radif = $radif++;
            $event->_datetime = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp()) .
                                '-' . jdate("Y/m/d H:i", $event->datetime_end->getTimestamp());
            $duration = $event->datetime_end->diff($event->datetime_start);
            $event->duration = $duration->format('%h ساعت');
            $event->_type = Event_model::GET_TYPE($event->type);
            $event->_itd = "";
            if($event->idt_chart_tree > 0){
                $event->_idt = Chart_tree_model::GET_NODE_TITLE_PATH($event->idt_chart_tree);
            }
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    protected function _user_has_edit_permission($id)
    {
        $id = intval($id);
        $user_has_permission = 
            (
                Permission_model::USER_HAS_PERMISSION("event.new")
                && ($id < 1)
            ) 
            || (
                Permission_model::USER_HAS_PERMISSION("event.edit")
                && ($id > 0)
            );
        return $user_has_permission;
    }

    // ------------------------------------------------------------------------

    public function edit($id, $callback)
    {
        $id = intval($id);
        if(!$this->_user_has_edit_permission($id)){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(8),
        ];

        $id = intval($id);

        if($id > 0){
            $data['page_title'] = "ویرایش رخداد";
        } else {
            $data['page_title'] = "ایجاد رخداد جدید";
        }

        $event = new Event_model($id);
        $event->persian_datetime_start = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->persian_datetime_end = jdate("Y/m/d H:i", $event->datetime_end->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->datetime_start_timestamp = $event->datetime_start->getTimestamp()*1000;
        $event->datetime_end_timestamp = $event->datetime_end->getTimestamp()*1000;
        
        $event->participants = Event_participant_model::FIND([
            'page_size'=>200,
            'guid_event'=>$event->guid,
            'order_by_type'=>"ASC",
        ]);
        foreach($event->participants as $participant){
            $participant->participantClass = $participant->participant_class;
            $participant->participantGuid = $participant->guid_participant;
            $participant->_role = Event_participant_model::GET_ROLE($participant->role);

            $participant->full_name = "";
            if($participant->participant_class === "Personel_model"){
                $personel = Personel_model::FIND([
                    'page_size'=>1,
                    'guid'=>$participant->guid_participant
                ]);
                $participant->full_name = Personel_model::GET_FULL_NAME($personel->PK());
            } else if($participant->participant_class === "Registration_model"){
                $registration = Registration_model::FIND_ONE_BY_GUID($participant->guid_participant);
                $participant->full_name = $registration->full_name();
            } else if ($participant->participant_class === "Registration_state_model"){
                $registrationState = Registration_state_model::FIND_ONE_BY_GUID($participant->guid_participant);
                $registration = Registration_model::FIND_ONE_BY_GUID($registrationState->guid_registration);
                $participant->full_name = $registration->full_name();
            }
        }

        $js_data = [
            '$event$'=>json_encode($event),
            '$pageId'=>$data['page_id'],
            '$saveUrl' => site_url("base/event/save"),
            '$callback'=> $callback,
            '$chartTree$'=>json_encode(Chart_tree_model::GET_TREE(0, ['flat_mode'=>true, 'indent'=>"----"])),
            '$types$'=>json_encode(Event_model::GET_TYPE()),
            '$searchUrl' => site_url('base/event/search_participants/'),
            '$typeMosahebeyeAvaliyeSabteName$'=>Event_model::TYPE_MOSAHEBEYE_AVALIYE_SABTE_NAME,
            '$typeMoshavereTakmiliSabteName$'=>Event_model::TYPE_MOSHAVERE_TAKMILI_SABTE_NAME,
            '$eventParticipantObject$'=>json_encode(new Event_participant_model()),
            '$roles$'=>json_encode(Event_participant_model::GET_ROLE()),
        ];

        $main_content = $this->twig("base/event/edit", $data, true);
        $main_content .= $this->load_js("base/event/edit.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $_event = $this->input->post("event");
        $id = intval($_event['id']);
        if(!$this->_user_has_edit_permission($id)){
            echo json_encode([ 
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }

        $event = Event_model::FIND_ONE_BY_GUID($_event['guid']);

        if(!$event || ($event->PK() < 1)){
            $event = new Event_model();
            $event->id_user = $this->current_user->PK();
        }

        $event->set_vars($_event, ['guid']);

        $event->datetime_start = jalali_to_gregorian_datetime($_event['persian_datetime_start']);
        $event->datetime_end = jalali_to_gregorian_datetime($_event['persian_datetime_end']);

        $v = $event->validate();
        if($v['code'] < 1){
            echo json_encode($v);
            return;
        }

        $event->save_history();

        $event->id_user_modify = $this->current_user->PK();
        $event->datetime_modify = new DateTime();
        $event->save();

        $event->participants = [];

        $participants = (isset($_event['participants'])) ? $_event['participants'] : [];
        foreach($participants as $_participant){
            $participant = Event_participant_model::FIND_ONE_BY_GUID($_participant['guid']);
            if(!$participant){
                $participant = Event_participant_model::CREATE_BY_ARRAY($_participant);
                $participant->id_user = $this->current_user->PK();
            } else {
                $participant->save_history();
                $participant->id_user_modify = $this->current_user->PK();
                $participant->datetime_modify = new DateTime();
                $participant->set_vars($_participant);
            }
            $participant->deleted = ($_participant['deleted'] === "true") ? true : false;
            $participant->save();
            if ($participant->deleted){
                $participant->dispatchEvent(Event_participant_model::EVENT_DELETE_PARTICIPANT);
            }
            $event->participants[] = $participant;
        }

        $event->persian_datetime_start = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->persian_datetime_end = jdate("Y/m/d H:i", $event->datetime_end->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->datetime_start_timestamp = $event->datetime_start->getTimestamp()*1000;
        $event->datetime_end_timestamp = $event->datetime_end->getTimestamp()*1000;
        
        foreach($event->participants as $participant){
            $participant->participantClass = $participant->participant_class;
            $participant->participantGuid = $participant->guid_participant;
            $participant->_role = Event_participant_model::GET_ROLE($participant->role);

            $participant->full_name = "";
            if($participant->participant_class === "Personel_model"){
                $personel = Personel_model::FIND([
                    'page_size'=>1,
                    'guid'=>$participant->guid_participant
                ]);
                $participant->full_name = Personel_model::GET_FULL_NAME($personel->PK());
            }
        }

        echo json_encode([
            'code'=>1,
            'message'=>"فرم با موفقیت ذخیره شد.",
            'event'=>$event,
        ]);
    }

    // ------------------------------------------------------------------------

    public function search_participants()
    {
        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));

        // $data['data'] = Event_model::FIND($data, $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $row){
            $row->radif = $radif++;
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function select_event_modal()
    {
        $type = input_post_string("type", '');
        $callback = input_post_string('callback','');
        $additional_data = input_post_string("additional_data","");
        $guid_participant = input_post_string("guid_participant", "");
        $participant_class = input_post_string("participant_class" , "");

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'انتخاب رخداد',
            'guid_participant'=> $guid_participant,
            'participant_class' => $participant_class,
        ];

        $types = Event_model::GET_TYPE();

        $js_data = [
            'pageId' => $data["page_id"],
            'searchUrl' => site_url('base/event/search_select_event_modal/'),
            'type'=>$type,
            'types'=>$types,
            'callback'=>$callback,
            'additionalData'=>$additional_data,
            'guidParticipant'=> $guid_participant,
            'participantClass' => $participant_class,
        ];

        $main_content = $this->twig("base/event/select_event_modal", $data, true);
        $main_content .= $this->twig("base/event/select_event_modal.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->set_layout('dialog');
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search_select_event_modal()
    {
        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 10),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));

        $data['type'] = input_post_string("type", null);
        $data['guid_participant'] = input_post_string("guid_participant", null);
        $data['participant_class'] = input_post_string("participant_class", null);

        $data['data'] = Event_model::FIND($data, $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $event){
            $event->radif = $radif++;
            $event->_datetime = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp()) .
                                '-' . jdate("Y/m/d H:i", $event->datetime_end->getTimestamp());
            $duration = $event->datetime_end->diff($event->datetime_start);
            $event->duration = $duration->format('%h ساعت');
            $event->_type = Event_model::GET_TYPE($event->type);
            $event->_itd = "";
            if($event->idt_chart_tree > 0){
                $event->_idt = Chart_tree_model::GET_NODE_TITLE_PATH($event->idt_chart_tree);
            }
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function add_participant_modal()
    {
        $guid = input_post_string("guid", "");
        $guid_event = input_post_string("guid_event", "");
        $guid_participant = input_post_string("guid_participant", "");
        $participant_class = input_post_string("participant_class", "");
        $role = input_post_string("role", "");
        $callback = input_post_string("callback", "");
        $additional_data = input_post_string("additional_data","");

        $data = [
            'page_id' => generateRandomString(8),
        ];

        $data['page_title'] = "افزودن شرکت کننده به رخداد";

        $event = null;
        $participant = null;

        if($guid){
            $participant = Event_participant_model::FINT_ONE_BY_GUID($guid);
            $event = Event_model::FIND_ONE_BY_GUID($participant->guid_event);
        } else {
            $event = Event_model::FIND_ONE_BY_GUID($guid_event);
            $participant = new Event_participant_model();
            $participant->guid_event = $event->guid;
            $participant->guid_participant = $guid_participant;
            $participant->participant_class = $participant_class;
            $participant->role = $role;
        }
        
        $event->persian_datetime_start = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->persian_datetime_end = jdate("Y/m/d H:i", $event->datetime_end->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->_type = Event_model::GET_TYPE($event->type);
        
        $participant->_role = Event_participant_model::GET_ROLE($participant->role);
        $participant->fullname = "####";
        if($participant->participant_class = "Registration_model"){
            $registration = Registration_model::FIND_ONE_BY_GUID($participant->guid_participant);
            $participant->fullname = $registration->student_name . ' ' . $registration->student_lastname;
        }

        $js_data = [
            '$event$'=>json_encode($event),
            '$participant$'=>json_encode($participant),
            '$pageId'=>$data['page_id'],
            '$saveUrl' => site_url("base/event/save"),
            '$callback$'=> $callback,
            '$additionalData$'=>$additional_data,
        ];

        $main_content = $this->twig("base/event/add_participant_modal", $data, true);
        $main_content .= $this->load_js("base/event/add_participant_modal.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    protected function _user_has_view_permission($id)
    {
        $id = intval($id);
        $user_has_permission = Permission_model::USER_HAS_PERMISSION("event.view");
        return $user_has_permission;
    }

    // ------------------------------------------------------------------------

    public function view($id)
    {
        $id = intval($id);
        if(!$this->_user_has_view_permission($id)){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(8),
            'object_class' => 'Event_model',
            'object_id' => $id,
        ];

        $id = intval($id);

        $data['page_title'] = "مشاهده رخداد";

        $event = new Event_model($id);
        $event->persian_datetime_start = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->persian_datetime_end = jdate("Y/m/d H:i", $event->datetime_end->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->_type = Event_model::GET_TYPE($event->type);
        $event->chart_tree = Chart_tree_model::GET_NODE_TITLE_PATH($event->idt_chart_tree);

        $personel = $this->current_user->personel();

        // $event_participant = Event_participant_model::FIND([
        //     'page_size'=>1,
        //     'guid_event'=>$event->guid,
        //     'guid_participant'=>$personel->guid,
        //     'participant_class'=>"Personel_model",
        // ]);

        // $data['event_view_hook'] = Hook::execute("event_view_hook", $event, $event_participant);
        $data['event_view_hook'] = Hook::execute("event_view_hook", $event);

        $js_data = [
            'pageId'=>$data['page_id'],
            'event'=>$event,
            // '$eventParticipant$'=>json_encode($event_participant),
        ];

        $main_content = $this->twig("base/event/view", $data, true);
        $main_content .= $this->twig("base/event/view.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function my_events()
    {
        Menu_hit_model::HIT('NdaO0YtZ');

        if (!Permission_model::USER_HAS_PERMISSION("event.my")) {
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'لیست رخداد های من',
        ];

        $js_data = [
            'pageId' => $data["page_id"],
            'viewUrl' => site_url('base/event/view_my_event/'),
            'searchUrl' => site_url('base/event/search_my_events/'),
        ];

        $main_content = $this->twig("base/event/my_events", $data, true);
        $main_content .= $this->twig("base/event/my_events.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search_my_events()
    {
        if(!Permission_model::USER_HAS_PERMISSION("event.my")){
            echo json_encode([
                'code'=>-1,
                'message'=>'دسترسی لازم برای مشاهده این صفحه را ندارید.'
            ]);
            return;
        }

        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));
        
        $current_personel = U_model::GET_PERSONEL($this->current_user);
        $data['guid_participant'] = $current_personel->guid;
        $data['participant_class'] = "Personel_model";

        $data['data'] = Event_model::FIND($data, $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $event){
            $event->radif = $radif++;
            $event->_datetime = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp()) .
                                '-' . jdate("Y/m/d H:i", $event->datetime_end->getTimestamp());
            $duration = $event->datetime_end->diff($event->datetime_start);
            $event->duration = $duration->format('%h ساعت');
            $event->_type = Event_model::GET_TYPE($event->type);
            $event->_itd = "";
            if($event->idt_chart_tree > 0){
                $event->_idt = Chart_tree_model::GET_NODE_TITLE_PATH($event->idt_chart_tree);
            }
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    protected function _user_has_view_my_event_permission($id)
    {
        $id = intval($id);
        $user_has_permission = Permission_model::USER_HAS_PERMISSION("event.my");
        return $user_has_permission;
    }

    // ------------------------------------------------------------------------

    public function view_my_event($id)
    {
        $id = intval($id);
        if(!$this->_user_has_view_my_event_permission($id)){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(8),
        ];

        $id = intval($id);

        $data['page_title'] = "مشاهده رخداد";

        $event = new Event_model($id);
        $event->persian_datetime_start = jdate("Y/m/d H:i", $event->datetime_start->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->persian_datetime_end = jdate("Y/m/d H:i", $event->datetime_end->getTimestamp(), '', "Asia/Tehran", "fa");
        $event->_type = Event_model::GET_TYPE($event->type);
        $event->chart_tree = Chart_tree_model::GET_NODE_TITLE_PATH($event->idt_chart_tree);

        $personel = $this->current_user->personel();

        $event_participant = Event_participant_model::FIND([
            'page_size'=>1,
            'guid_event'=>$event->guid,
            'guid_participant'=>$personel->guid,
            'participant_class'=>"Personel_model",
        ]);

        $data['my_event_view_hook'] = Hook::execute("my_event_view_hook", $event, $event_participant);

        $js_data = [
            'pageId'=>$data['page_id'],
            'event'=>$event,
            'eventParticipant'=>$event_participant,
        ];

        $main_content = $this->twig("base/event/view_my_event", $data, true);
        $main_content .= $this->twig("base/event/view_my_event.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------
}