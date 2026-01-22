import { IFilter, ISelectOptionItem } from "@/types";


export const publish: ISelectOptionItem[] = [
    { value: '1', label: 'Không hoạt động' },
    { value: '2', label: 'Hoạt động' },
]

export const chooseAll: ISelectOptionItem = { value: '0', label: 'Chọn tất cả' }

export const filter: IFilter[] = [
    {
        key : 'per_page',
        placeholder: 'Chọn số bản ghi',
        defaultValue: '20',
        options: ['20', '30', '40', '50', '60', '70', '80', '90', '100'].map(item => (
            {
                label: `${item} bản ghi`,
                value: item 

            })),
        className: 'w-[180px]'    
        
    },
    {
        key: 'publish',
        placeholder: 'Chọn trạng thái',
        defaultValue: '0',
        options: [
            {...chooseAll},
            ...publish          
        ],
        className: 'w-[180px]'    
    }
]