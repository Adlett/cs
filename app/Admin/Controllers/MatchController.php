<?php

namespace App\Admin\Controllers;

use App\Helpers\StatusHelper;
use App\Models\Country;
use App\Models\Map;
use App\Models\TempMatch;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class MatchController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Справочник стран';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new TempMatch());

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Наименование'))->editable();
        $grid->column('format', __('Best of'));
        $grid->column('mode', __('Режим'));
        $grid->column('updated_at', __('Updated at'));

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed   $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Country::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Наименование'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new TempMatch());

        $form->display('id', __('ID'));
        $form->text('name', __('Наименование'))->required()->rules('required');
        $form->text('password', __('Пароль'))->required()->rules('required');
        $form->select('format', __('Best of'))->options(TempMatch::formatList());
        $form->select('mode', __('Режим'))->options(TempMatch::modeList());
        $form->select('map_id', __('Карта'))->options(Map::all()->mapWithKeys(function($item){
            return [$item->id => $item->display_name];
        }));

        $form->saving(function (Form $form) {
            $form->model()->status = StatusHelper::MATCH_STATUS_CREATED;
        });

        return $form;
    }
}
