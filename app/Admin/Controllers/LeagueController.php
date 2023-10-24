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
        $grid->column('mode', __('Режим'))->editable('select', TempMatch::modeList());
        $grid->column('banner_url', 'Баннер')->image('');
        $grid->column('avatar_url', 'Аватар')->image('');
        $grid->column('start_date', __('Дата начала'))->editable('datetime');
        $grid->column('end_date', __('Дата окончания'))->editable('datetime');
        $grid->column('organizer', __('Организатор'))->editable();
        $grid->column('status', __('Статус'))->editable('select', StatusHelper::MAIN_STATUS_LIST);
        $grid->column('description',  __('Описание'))->editable('textarea');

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
        $show = new Show(Leagues::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Наименование'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));
        $show->banner_url('Баннер')->image();
        $show->avatar_url('Аватар')->image();
        $show->field('mode', __('Режим'))->using(TempMatch::modeList());
        $show->field('start_date', 'Дата начала');
        $show->field('end_date', 'Дата окончания');
        $show->field('prize_fund', 'Призовой фонд')->symbol('₸');
        $show->field('organizer', __('Организатор'));
        $show->field('status', __('Статус'))->using(StatusHelper::MAIN_STATUS_LIST);
        $show->field('description',  __('Описание'));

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

        $form->text('name', __('Наименование'))->required()->rules('required');
        $form->image('banner_url', __('Banner url'))->move('images')->uniqueName();
        $form->image('avatar_url', __('Avatar url'))->move('images')->uniqueName();
        $form->select('mode', __('Режим'))->options(TempMatch::modeList());
        $form->datetime('start_date', 'Дата начала');
        $form->datetime('end_date', 'Дата окончания');
        $form->currency('prize_fund', 'Призовой фонд')->symbol('₸');
        $form->text('organizer', __('Организатор'));
        $form->select('status', __('Статус'))->options(StatusHelper::MAIN_STATUS_LIST)->required()->rules('required');
        $form->textarea('description',  __('Описание'));

        return $form;
    }
}
