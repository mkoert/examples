import { EventsHandler, IEventHandler } from "@nestjs/cqrs";
import UserWasRegistered from "./user-was-registered";

@EventsHandler(UserWasRegistered)
export class UserWasRegisteredHandler implements IEventHandler<UserWasRegistered> {
    handle(event: UserWasRegistered) {
        console.log(`[Event] User was registered: ${event.id}`);
    }

} 