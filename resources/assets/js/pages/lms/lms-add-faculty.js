import { select2Base } from '../../configs/select2-config';


export const initializeFaculty=()=>{
    $(function () {
      const facultyTemplate = $('#faculty-template');
      const facultiesContent = $('#faculty-content');
      select2Base($('.user-faculty'), 'users');

      $(document).on('click', '.add-faculty', function (e) {
        e.preventDefault();
        let tmp = facultyTemplate.clone();
        tmp.removeClass('d-none');
        tmp.removeAttr('id');
        tmp.addClass('bg-success-10');
        let currentSelect = tmp.find('.user-faculty-temp');
        currentSelect.removeClass('user-faculty-temp').addClass('user-faculty');
        select2Base(currentSelect, 'users');
        facultiesContent.append(tmp);
      });
      $(document).on('click', '.delete-faculty', function (e) {
        e.preventDefault();
        $(this).closest('div .faculty-item').remove();
      });
      $(document).on('change', 'input[type=checkbox].faculty-is-main', function () {
        let target = 0;
        if ($(this).is(':checked')) {
          target = 1;
        }
        $(this).parent().find('input[type=hidden]').val(target);
      });
    });
}
