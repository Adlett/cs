<?php

namespace App\Admin\Controllers;

use App\Helpers\StatusHelper;
use App\Models\City;
use App\Models\Country;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class CityController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Справочник городов';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new City());

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Наименование'))->editable();
        $grid->column('status', __('Статус'))->editable('select', StatusHelper::MAIN_STATUS_LIST);
        $grid->column('created_at', __('Created at'));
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
        $show = new Show(City::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Наименование'));
        $show->field('status', __('Статус'));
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
        $form = new Form(new City());

        $form->display('id', __('ID'));
        $form->text('name', __('Наименование'))->required()->rules('required');
        $form->select('status', __('Статус'))->options(StatusHelper::MAIN_STATUS_LIST)->required()->rules('required');

        return $form;
    }
}
