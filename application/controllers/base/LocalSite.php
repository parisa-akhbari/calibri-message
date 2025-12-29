<?php


defined('BASEPATH') or exit('No direct script access allowed');

class LocalSite extends Authenticated_Controller
{
    public function index()
    {
        Menu_hit_model::HIT('hdcnuXKi');

        $data = [
            'pageId' => generateRandomString(6),
            'pageTitle' => 'محل ها',
            'actionUrl' => base_url('base/localSite'),
        ];

        // ------------------------------------------------
        $schools = [];
        $schools['default'] = [
            'label'=>"انتخاب",
            'value'=>''
        ];
        $_schools = Branch_model::FIND([
            'page_size'=>100,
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

        $data['schools'] = json_encode($schools);

        $main_content = $this->twig("base/localSite/index", $data, true);
        $main_content .= $this->twig("base/localSite/index.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search()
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

        $data['data'] = LocalSiteModel::FIND($data, $data['numRows']);

        $radif = 1;
        $date = new DateTime("1800-01-01 00:00:00");

        foreach ($data['data'] as $record) {
            $record->radif = $radif++;
            if ($record->idChartTree) {
                $record->branch = Chart_tree_model::GET_NODE_TITLE($record->idChartTree);
            }
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function edit($id, $callback = '')
    {
        $id = intval($id);
        $room = new LocalSiteModel($id);

        if ($id > 0) {
        } else {
        }

        $data = [
            'pageId' => generateRandomString(8),
            'pageTitle' => 'ایجاد محل',
            'callback' => $callback,
            'actionUrl' => base_url('base/localSite'),
            'room' => $room,
        ];

        $branches = [];
        $_schools = Branch_model::FIND([
            'page_size' => 100,
        ]);
        if (count($_schools) > 0) {
            foreach ($_schools as $branch) {
                $b = Chart_tree_model::FIND([
                    'page_size' => 1,
                    'xtype' => Chart_tree_model::XTYPE_BRANCH,
                    'idx' => $branch->idb
                ]);
                if ($b) {
                    $branches[] = [
                        'label' => $branch->title_fa,
                        'value' => $b->idt
                    ];
                }
            }
        }
        $data['branches'] = $branches;

        $main_content = $this->twig("base/localSite/edit", $data, true);
        $main_content .= $this->twig("base/localSite/edit.js", $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $_localSite = $this->input->post("localSite");
        $localSite = LocalSiteModel::FIND_ONE_BY_GUID($_localSite['guid']);
        if (!$localSite) {
            $localSite = new LocalSiteModel();
            $localSite->guid = $_localSite['guid'];
        }
        $localSite->title = $_localSite['title'];
        $localSite->capacity = $_localSite['capacity'];
        $localSite->type = $_localSite['type'];
        $localSite->idChartTree = $_localSite['idChartTree'];
        $localSite->isInternal = $_localSite['isInternal'] == 'true' ? 1 : 0;
        $v = $localSite->validate();
        if ($v["code"] < 1) {
            echo json_encode($v);
            return;
        }
        $localSite->save();

        echo json_encode([
            'code' => 1,
            'message' => "محل با موفقیت ذخیره شد.",
        ]);
    }

    // ------------------------------------------------------------------------

}
