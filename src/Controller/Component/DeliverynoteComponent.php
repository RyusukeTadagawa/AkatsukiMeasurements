<?php
namespace App\Controller\Component;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;

class DeliverynoteComponent extends Component {

    /* 配送センターからの納品状況を表示 */
    public function deliverynote()
    {
        $query = TableRegistry::get('DeliPickings')->find();
        $history = $query
        ->select([
			'orderdetail.MeasSize1', 
			'orderdetail.MeasSize2', 
			'orderdetail.OdrCnt', 
			'orderdetail.EoNotes',
			'schoolitem.ItemName', 
			'DeliPicCnt' => $query->func()->sum('delipickingdetail.DeliPicCnt'), 
			'delipickingdetail.DeliPicSts', 
			'schoolitem.OutDiv', 
        ])

		->join([
			'table' => 'tbdelipickingdetail',
			'alias' => 'delipickingdetail',
			'type'  => 'INNER',
			'conditions' => 'DeliPickings.DeliPicId = delipickingdetail.DeliPicId'
		])

		->join([
			'table' => 'tbpickingdetail',
			'alias' => 'pickingdetail',
			'type'  => 'INNER',
			'conditions' => 'delipickingdetail.PicDtlId = pickingdetail.Id'
		])

		->join([
			'table' => 'tborder',
			'alias' => 'orders',
			'type'  => 'INNER',
			'conditions' => 'pickingdetail.OdrId = orders.Id'
		])

		->join([
			'table' => 'tborderdetail',
			'alias' => 'orderdetail',
			'type'  => 'INNER',
			'conditions' => 'pickingdetail.OdrdetailId = orderdetail.Id'
		])

		->join([
			'table' => 'tbschoolitemdetail',
			'alias' => 'schoolitemdetail',
			'type'  => 'INNER',
			'conditions' => 'orderdetail.schoolitemdetailid = schoolitemdetail.Id'
		])

		->join([
			'table' => 'tbschoolitem',
			'alias' => 'schoolitem',
			'type'  => 'INNER',
			'conditions' => 'schoolitemdetail.schoolitemid = schoolitem.Id'
		])

		->join([
			'table' => 'tbschool',
			'alias' => 'school',
			'type'  => 'INNER',
			'conditions' => 'orders.SchCode = school.SchCode'
		])

		->join([
			'table' => 'tbstudent',
			'alias' => 'student',
			'type'  => 'INNER',
			'conditions' => 'orders.studentid = student.Id'
		])

        ->where([
            'orders.studentid =' => $this->request->getSession()->read('Auth.User.Id'),
            'orders.id =' => $this->request->getQuery('OrderId'),
            'DeliPickings.UpdSts !=' => 9,
            'delipickingdetail.UpdSts !=' => 9,
            'pickingdetail.UpdSts !=' => 9,
            'orders.UpdSts !=' => 9,
            'orderdetail.UpdSts !=' => 9,
            'schoolitemdetail.UpdSts !=' => 9,
            'schoolitem.UpdSts !=' => 9,
            'school.UpdSts !=' => 9,
            'student.UpdSts !=' => 9
        ])

        ->group([
            'orderdetail.MeasSize1', 'orderdetail.MeasSize2', 'orderdetail.OdrCnt', 'orderdetail.EoNotes',
			'schoolitem.ItemName', 'delipickingdetail.DeliPicSts', 
        ])

        ->order(['orderdetail.DispOdr' => 'ASC']);


        return $history;
    }




    /* 配送センターからの納品状況を表示（自宅へ配送しない商品も含めて表示用） */
    public function deliverynote_ALL()
    {
        $query = TableRegistry::get('Orders')->find();
        $history = $query
        ->select([
			'orderdetail.MeasSize1', 
			'orderdetail.MeasSize2', 
			'orderdetail.OdrCnt', 
			'orderdetail.EoNotes',
			'schoolitem.ItemName', 
			'DeliPicCnt' => $query->func()->sum('delipickingdetail.DeliPicCnt'), 
			'delipickingdetail.DeliPicSts', 
			'schoolitem.OutDiv', 
        ])

		->join([
			'table' => 'tborderdetail',
			'alias' => 'orderdetail',
			'type'  => 'INNER',
			'conditions' => 'orders.Id = orderdetail.OdrId'
		])

		->join([
			'table' => 'tbschoolitemdetail',
			'alias' => 'schoolitemdetail',
			'type'  => 'INNER',
			'conditions' => 'orderdetail.schoolitemdetailid = schoolitemdetail.Id'
		])

		->join([
			'table' => 'tbschoolitem',
			'alias' => 'schoolitem',
			'type'  => 'INNER',
			'conditions' => 'schoolitemdetail.schoolitemid = schoolitem.Id and schoolitem.ItemCode != "0101" and schoolitem.ItemCode != "0102" and schoolitem.ItemCode != "0103" and schoolitem.ItemCode != "0104"'
		])

		->join([
			'table' => 'tbschool',
			'alias' => 'school',
			'type'  => 'INNER',
			'conditions' => 'orders.SchCode = school.SchCode'
		])

		->join([
			'table' => 'tbstudent',
			'alias' => 'student',
			'type'  => 'INNER',
			'conditions' => 'orders.studentid = student.Id'
		])

		->join([
			'table' => 'tbpickingdetail',
			'alias' => 'pickingdetail',
			'type'  => 'LEFT',
			'conditions' => 'orderdetail.id = pickingdetail.OdrdetailId AND pickingdetail.UpdSts !="9"'
		])

		->join([
			'table' => 'tbdelipickingdetail',
			'alias' => 'delipickingdetail',
			'type'  => 'LEFT',
			'conditions' => 'pickingdetail.id = delipickingdetail.PicDtlId AND delipickingdetail.UpdSts !="9"'
		])


        ->where([
            'orders.studentid =' => $this->request->getSession()->read('Auth.User.Id'),
            'orders.id =' => $this->request->getQuery('OrderId'),
            'orders.UpdSts !=' => 9,
            'orderdetail.OdrCnt !=' => 0,
            'orderdetail.UpdSts !=' => 9,
            'schoolitemdetail.UpdSts !=' => 9,
            'schoolitem.UpdSts !=' => 9,
            'school.UpdSts !=' => 9,
            'student.UpdSts !=' => 9
        ])

        ->group([
            'orderdetail.MeasSize1', 'orderdetail.MeasSize2', 'orderdetail.OdrCnt', 'orderdetail.EoNotes',
			'schoolitem.ItemName', 'delipickingdetail.DeliPicSts', 
        ])

        ->order(['orderdetail.DispOdr' => 'ASC']);


        return $history;
    }


}