import AppLayout from '@/layouts/app-layout';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import CustomPageHeading from '@/components/custom-page-heading';
import CustomCard from '@/components/custom-card';
import { PageConfig } from '@/types';
import { PlusCircle } from 'lucide-react';
import { Button } from '@/components/ui/button';
import CustomFilter from '@/components/custom-filter';
import { filter } from '@/constant/filter';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Quản lý nhóm thành viên',
        href: '/user_catalogue',
    },
];

const pageConfig: PageConfig = {
    heading: 'Quản lý nhóm thành viên',
    cardHeading: 'Bảng quản lý danh sách nhóm thành viên',
    CardDescription: 'Quản lý danh sách nhóm thành viên, sư dụng các chức năng để lọc dữ liệu',
    module: '/user_catalogue',
    filters: [...filter],
};

export default function UserCatalogueIndex() {
    return (
           <AppLayout breadcrumbs={breadcrumbs}>
               <Head title={pageConfig.heading} />
               <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl page-wrapper" >
                    <CustomPageHeading
                       heading={pageConfig.heading}
                       breadcrumbs={breadcrumbs}
                   />
                    <div className="page-container">
                        <CustomCard
                            isShowHeader
                            title={pageConfig.cardHeading}
                            description={pageConfig.CardDescription}
                            // isShowFooter
                        >
                            <div className='flex items-center justify-between mb-[10px]'>
                                <CustomFilter 
                                    filters={pageConfig.filters} 
                                />
                                <Link href={`${pageConfig.module}/create`} >
                                    <Button className='bg-[#ed5565] shadow-sm rounded-[5px] hover:bg-[#e74c3c] cursor-pointer'>
                                        <PlusCircle />
                                        <span>Thêm bản ghi mới</span>
                                    </Button>
                                </Link>
                            </div>
                        </CustomCard>
                    </div>
               </div>
           </AppLayout>
       );
}
