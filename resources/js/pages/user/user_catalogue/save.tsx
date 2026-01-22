import AppLayout from '@/layouts/app-layout';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Form } from '@inertiajs/react';
import CustomPageHeading from '@/components/custom-page-heading';
import type { IDateTime, PageConfig } from '@/types';
import CustomCard from '@/components/custom-card';
import CustomNotice from '@/components/custom-notice';
import { Button } from "@/components/ui/button" 
import user_catalogue from '@/routes/user_catalogue';
import { Loader2 } from "lucide-react"
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/input-error';
import { Textarea } from '@/components/ui/textarea';
import { useRef } from 'react';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Thêm mới nhóm thành viên',
        href: '',
    },
];


const pageConfig: PageConfig = {
    heading: 'Quản lý nhóm thành viên',
    cardHeading: 'Thông tin chung',
    CardDescription: 'Nhập đày đủ các thông tin dưới đây',
}


export interface UserCatalogue extends IDateTime{
    id: number;
    name: string;
    canonical: string;
    description: string;
}
interface UserCatalogueSaveProps {
    record?: UserCatalogue
}

export default function UserCatalogueSave({ record }: UserCatalogueSaveProps) {

    const buttionAction = useRef("");
    const  isEdit = !!record;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={pageConfig.heading} />
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl page-wrapper" >
               <CustomPageHeading
                    heading={pageConfig.heading}
                    breadcrumbs={breadcrumbs}
                />
                <div className="page-container">
                    <div className="grid grid-cols-12 gap-4">
                        <div className="col-span-5">
                            <CustomNotice />
                        </div>

                        <div className="col-span-7">
                           <Form 
                                options={{
                                    preserveScroll: true,
                                    preserveState: false,
                                }}
                                action={isEdit ? user_catalogue.update(record.id).url : user_catalogue.store().url}
                                method="post"
                                resetOnSuccess={['name', 'canonical', 'description']}
                                transform={(data)=> ({
                                    ...data, 
                                    ...( isEdit ?{ _method: 'put' } : {} ),
                                    save_and_redirect: buttionAction.current
                                })}                      
                           >
                                {({ processing, errors }) => (
                                <>
                                    <CustomCard
                                        isShowHeader
                                        title={pageConfig.cardHeading}
                                        description={pageConfig.CardDescription}
                                    >
                                    <div className='grid grid-cols-2 gap-4 mb-[20px]'>
                                            <div className='col-span-1'>
                                                <Label htmlFor="name" className='mb-[10px]'>Tên nhóm thành viên</Label>
                                                <Input
                                                    id="name"
                                                    type="text"
                                                    name="name"
                                                    autoFocus
                                                    tabIndex={1}
                                                    autoComplete="name"
                                                    placeholder="Nhập tên nhóm thành viên"
                                                    defaultValue={record?.name}
                                                />
                                                <InputError message={errors.name} className='mt-[5px]'/>
                                            </div>
                                            <div className='col-span-1'>
                                                 <Label htmlFor="canonical" className='mb-[10px]'>Từ khoá</Label>
                                                <Input
                                                    id="canonical"
                                                    type="text"
                                                    name="canonical"
                                                    autoFocus
                                                    tabIndex={1}
                                                    autoComplete="canonical"
                                                    placeholder="Nhập từ khoá "
                                                    defaultValue={record?.canonical}
                                                />
                                                <InputError message={errors.canonical} className='mt-[5px]'/>
                                            </div>
                                         </div>
                                          <Label htmlFor="description" >Mô tả ngắn</Label>
                                            <Textarea 
                                                id="description"
                                                name="description"
                                                className='h-[168px]'
                                                autoFocus
                                                tabIndex={1}
                                                autoComplete=""
                                                placeholder="Nhập mô tả ngắn"
                                                defaultValue={record?.description}
                                            />
                                         <div>

                                         </div>
                                        
                                        <div className='mt-[20px]'>
                                            <div className='flex space-x-2'>
                                                <Button
                                                className='bg-[#1a7bb9] rounded-[5px] font-light cursor-pointer'
                                                type="submit"
                                                tabIndex={4}
                                                disabled={processing}
                                                data-test="login-button"
                                                onClick={() => {buttionAction.current = ''}}
                                            > 
                                                {processing && (
                                                    <Loader2 className="animate-spin h-4 w-4"></Loader2>
                                                )}
                                                Lưu lại
                                            </Button>
                                            <Button
                                                className='bg-[#1a7bb9] rounded-[5px] font-light cursor-pointer'
                                                type="submit"
                                                tabIndex={4}
                                                disabled={processing}
                                                onClick={() => {buttionAction.current = 'redirect'}}
                                            > 
                                                {processing && (
                                                    <Loader2 className="animate-spin h-4 w-4"></Loader2>
                                                )}
                                                Lưu lại và đóng
                                            </Button>
                                            </div>
                                        </div>
                                    </CustomCard>
                                </>
                            )}
                           </Form>
                        </div>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
