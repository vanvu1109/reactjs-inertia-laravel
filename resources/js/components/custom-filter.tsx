import user_catalogue from "@/routes/user_catalogue"
import { IFilter } from "@/types"
import { Form } from "@inertiajs/react"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import { Input } from "./ui/input"
import { Button } from "./ui/button"
interface CustomFilterProps {
    filters?: IFilter[],
}
import { Search } from "lucide-react"
import { Loader2 } from "lucide-react"
const CustomFilter = ({
    filters
}: CustomFilterProps) => {
  return (
    <Form 
        method="get"
        action={user_catalogue.index().url}
        options={{
            preserveScroll: true,
            // preserveState: false,
        }}

    >
        {({ processing }) => (
            <>
               <div className="flex items-center gap-2">
                    {filters?.map((filter) => (
                        <Select
                                key={filter.key}
                                onValueChange={() => {}}
                                value={filter.defaultValue}
                        >
                                <SelectTrigger className={`"w-[180px] cursor-pointer rounded-[5px]" ${filter.className ? filter.className : ''}` }>
                                    <SelectValue placeholder={filter.placeholder}/>
                                </SelectTrigger>
                                <SelectContent>
                                    {filter.options.map((option) => (
                                        <SelectItem key={option.value} value={option.value}>
                                            {option.label}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                    ))}
                    <Input
                        type="text"
                        placeholder="Nhập từ khoá tìm kiếm ở đây"
                        className="w-[250px] text-[8px] rounded-[5px]"
                    />
                    <Button className="rounded-[5px] cursor-pointer bg-[#0088ff] hover:bg-[#0088ff]/80 font-bold text-white"
                    >
                        {processing ? <Loader2 className="animate-spin h-4 w-4"></Loader2> :  <Search className="h-4 w-4"/>}
                        <span>Tìm kiếm</span>
                    </Button>
                </div>
            </>
        )}
    </Form>
    )
}

export default CustomFilter
