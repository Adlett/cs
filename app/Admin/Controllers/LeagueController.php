<?php

namespace App\Admin\Controllers;

use App\Helpers\StatusHelper;
use App\Models\Country;
use App\Models\Leagues;
use App\Models\Map;
use App\Models\TempMatch;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class LeagueController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Справочник лиг';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Leagues());

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Наименование'))->editable();
        $grid->column('format', __('Best of'));
        $grid->column('banner_url', 'Баннер')->image(\Storage::disk('admin')->url(''));
        $grid->column('avatar_url', 'Аватар')->image('');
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
        $form = new Form(new Leagues());

        $form->display('id', __('ID'));
        $form->text('name', __('Наименование'))->required()->rules('required');
        $form->image('banner_url', __('Banner url'))->move('images')->uniqueName();
        $form->image('avatar_url', __('Avatar url'))->move('images')->uniqueName();
        $form->select('mode', __('Режим'))->options(TempMatch::modeList());
        $form->input('prize_fund');

        return $form;
    }
}
