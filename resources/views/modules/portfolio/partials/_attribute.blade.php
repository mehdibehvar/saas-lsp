<div class="input-group">
    <label>ویژگی ها</label>
    <select name="attributes[]" class="select2" multiple id="attributes_list"
            data-preselected-ids="{{ isset($selectedIds)? json_encode($selectedIds):null }}">
    </select>
</div>
